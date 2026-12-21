<?php

namespace onix\telegram\storage;

use onix\telegram\entities\CallbackQuery;
use onix\telegram\entities\Chat;
use onix\telegram\entities\ChosenInlineResult;
use onix\telegram\entities\EditedChannelPost;
use onix\telegram\entities\EditedMessage;
use onix\telegram\entities\InlineQuery;
use onix\telegram\entities\Message;
use onix\telegram\entities\payments\PreCheckoutQuery;
use onix\telegram\entities\payments\ShippingQuery;
use onix\telegram\entities\User;
use onix\telegram\exceptions\TelegramException;
use onix\telegram\models\CallbackQuery as CallbackQueryRepo;
use onix\telegram\models\ChosenInlineResult as ChosenInlineResultRepo;
use onix\telegram\models\EditedMessage as EditedMessageRepo;
use onix\telegram\models\InlineQuery as InlineQueryRepo;
use onix\telegram\models\Message as MessageRepo;
use onix\telegram\models\PreCheckoutQuery as PreCheckoutQueryRepo;
use onix\telegram\models\ShippingQuery as ShippingQueryRepo;

class MessageRepository
{
    use StorageHelpers;

    private ChatRepository $_chats;

    public function __construct(?ChatRepository $chats = null)
    {
        $this->_chats = $chats ?? new ChatRepository();
    }

    /**
     * Fetch message(s) from DB
     *
     * @param int|null $limit Limit the number of messages to fetch
     *
     * @return MessageRepo[] Fetched data or false if not connected
     */
    public function selectMessages(?int $limit = null): array
    {
        $query = MessageRepo::find()->orderBy(['id' => SORT_DESC]);
        if ($limit !== null) {
            $query->limit($limit);
        }

        $result = [];
        foreach ($query->all() as $model) {
            if ($model instanceof MessageRepo) {
                $result[] = $model;
            }
        }

        return $result;
    }

    /**
     * Insert Message request in db
     *
     * @param Message $entity
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     */
    public function messageRequestInsert(Message $entity): bool
    {
        $date = self::getTimestamp($entity->date);

        // Insert chat, update chat id in case it migrated
        $chat = $entity->chat;
        $this->_chats->chatInsert($chat, $entity->migrateToChatId);

        $sender_chat = $entity->__get('senderChat');
        if ($sender_chat instanceof Chat) {
            $this->_chats->chatInsert($sender_chat);
            $sender_chat_id = $sender_chat->id;
        } else {
            $sender_chat_id = null;
        }

        // Insert user and the relation with the chat
        $user = $entity->__get('from');
        if ($user instanceof User) {
            $this->_chats->userUpsert($user, $chat);
        }

        // Insert the forwarded message user in users table
        $forward_date = $entity->forwardDate ? self::getTimestamp($entity->forwardDate) : null;

        $forward_from = $entity->__get('forwardFrom');
        if ($forward_from instanceof User) {
            $this->_chats->userUpsert($forward_from);
            $forward_from_id = $forward_from->id;
        } else {
            $forward_from_id = null;
        }

        $forward_from_chat = $entity->__get('forwardFromChat');
        if ($forward_from_chat instanceof Chat) {
            $this->_chats->chatInsert($forward_from_chat);
            $forward_from_chat_id = $forward_from_chat->id;
        } else {
            $forward_from_chat_id = null;
        }

        $via_bot_id = null;
        $via_bot = $entity->__get('viaBot');
        if ($via_bot instanceof User) {
            $this->_chats->userUpsert($via_bot);
            $via_bot_id = $via_bot->id;
        }

        // New and left chat member
        $new_chat_members_ids = null;
        $left_chat_member_id  = null;

        $new_chat_members = $entity->__get('newChatMembers');
        if (is_array($new_chat_members) && $new_chat_members !== []) {
            foreach ($new_chat_members as $new_chat_member) {
                if ($new_chat_member instanceof User) {
                    // Insert the new chat user
                    $this->_chats->userUpsert($new_chat_member, $chat);
                    $new_chat_members_ids[] = $new_chat_member->id;
                }
            }
        } else {
            $left_chat_member = $entity->__get('leftChatMember');
            if ($left_chat_member instanceof User) {
                // Insert the left chat user
                $this->_chats->userUpsert($left_chat_member, $chat);
                $left_chat_member_id = $left_chat_member->id;
            }
        }

        $user_id = $user instanceof User ? $user->id : null;
        $chat_id = $chat->id;

        $reply_to_message_id = null;
        $reply_to_chat_id    = null;
        $reply_to_message    = $entity->__get('replyToMessage');
        if ($reply_to_message instanceof Message) {
            $reply_to_message_id = $reply_to_message->messageId;
            // please notice that, as explained in the documentation, reply_to_message don't contain other
            // reply_to_message field so recursion deep is 1
            $this->messageRequestInsert($reply_to_message);
            $reply_to_chat_id = $reply_to_message->chat->id;
        }

        $repo = MessageRepo::findOne(['chatId' => $chat_id, 'id' => $entity->messageId]);
        if ($repo === null) {
            $repo = new MessageRepo(['chatId' => $chat_id, 'id' => $entity->messageId]);
        }

        $repo->assign($entity);
        if ($user_id !== null) {
            $repo->userId = $user_id;
        }
        $repo->date = $date;
        if ($sender_chat_id !== null) {
            $repo->senderChatId = $sender_chat_id;
        }
        $repo->forwardFrom = $forward_from_id;
        $repo->forwardFromChat = $forward_from_chat_id;
        $repo->forwardDate = $forward_date;
        $repo->replyToChat = $reply_to_chat_id;
        $repo->replyToMessage = $reply_to_message_id;
        $repo->viaBot = $via_bot_id;
        $repo->editDate = self::getTimestamp($entity->editDate);
        $repo->newChatMembers = $new_chat_members_ids;
        $repo->leftChatMember = $left_chat_member_id;

        if (!$repo->save()) {
            \Yii::warning(['Message save error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('Message save error', $repo));
        }

        return true;
    }

    /**
     * Insert Edited Message request in db
     *
     * @param EditedChannelPost|EditedMessage $entity
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     * @throws \Exception
     */
    public function editedMessageRequestInsert(EditedMessage|EditedChannelPost $entity): bool
    {
        $date = self::getTimestamp($entity->date);
        $edit_date = self::getTimestamp($entity->editDate);

        // Insert chat
        $chat = $entity->chat;
        $this->_chats->chatInsert($chat);

        // Insert user and the relation with the chat
        $user = $entity->__get('from');
        if ($user instanceof User) {
            $this->_chats->userUpsert($user, $chat);
        }

        $user_id = $user instanceof User ? $user->id : null;

        $repo = new EditedMessageRepo();
        $repo->assign($entity);
        $repo->chatId = $chat->id;
        $repo->userId = $user_id;
        $repo->date = $date;
        $repo->editDate = $edit_date ?? $date;

        if (!$repo->insert()) {
            \Yii::warning(['Edited Message save error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('Edited Message save error', $repo));
        }

        $entity->editedMessageId = $repo->_id;

        return true;
    }

    /**
     * Insert inline query request into database
     *
     * @param InlineQuery $entity
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     */
    public function inlineQueryRequestInsert(InlineQuery $entity): bool
    {
        $user_id = null;

        $user = $entity->__get('from');
        if ($user instanceof User) {
            $user_id = $user->id;
            $this->_chats->userUpsert($user);
        }

        $repo = InlineQueryRepo::findOne(['_id' => $entity->id]);
        if ($repo === null) {
            $repo = new InlineQueryRepo(['_id' => $entity->id]);
        }

        $repo->assign($entity);
        if ($user_id !== null) {
            $repo->userId = $user_id;
        }


        if (!$repo->save()) {
            \Yii::warning(['Inline query save error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('Inline query save error', $repo));
        }

        return true;
    }

    /**
     * Insert chosen inline result request into database
     *
     * @param ChosenInlineResult $entity
     *
     * @return string ID if the insert was successful
     *
     * @throws TelegramException
     */
    public function chosenInlineResultRequestInsert(ChosenInlineResult $entity): string
    {
        $user_id = null;

        $user = $entity->__get('from');
        if ($user instanceof User) {
            $user_id = $user->id;
            $this->_chats->userUpsert($user);
        }

        $repo = new ChosenInlineResultRepo();
        $repo->assign($entity);
        $repo->_id = $entity->resultId;
        $repo->userId = $user_id;

        if (!$repo->save()) {
            \Yii::warning(['Inline result save error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('Inline result save error', $repo));
        }

        return $repo->_id;
    }

    /**
     * Insert callback query request into database
     *
     * @param CallbackQuery $entity
     *
     * @return string ID if the insert was successful
     *
     * @throws TelegramException
     */
    public function callbackQueryRequestInsert(CallbackQuery $entity): string
    {
        $repo = CallbackQueryRepo::findOne(['_id' => $entity->id]);
        if ($repo === null) {
            $repo = new CallbackQueryRepo(['_id' => $entity->id]);
        }

        $user_id = null;

        $user = $entity->__get('from');
        if ($user instanceof User) {
            $user_id = $user->id;
            $this->_chats->userUpsert($user);
        }

        $chat_id    = null;
        $message_id = null;
        $message = $entity->__get('message');
        if ($message instanceof Message) {
            $chat_id = $message->chat->id;
            $message_id = $message->messageId;

            // Do not overwrite an already stored message with the callback's copy:
            // edits are delivered (and stored) separately via edited_message updates.
            $is_message = MessageRepo::find()->where(['chatId' => $chat_id, 'id' => $message_id])->exists();
            if (!$is_message) {
                $this->messageRequestInsert($message);
            }
        }

        $repo->assign($entity);
        $repo->userId = $user_id;
        $repo->chatId = $chat_id;
        $repo->messageId = $message_id;

        if (!$repo->save()) {
            \Yii::warning(['Callback query save error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('Callback query save error', $repo));
        }

        return $repo->_id;
    }

    /**
     * Insert shipping query request into database
     *
     * @param ShippingQuery $entity
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     */
    public function shippingQueryRequestInsert(ShippingQuery $entity): bool
    {
        $repo = ShippingQueryRepo::findOne(['_id' => $entity->id]);
        if ($repo === null) {
            $repo = new ShippingQueryRepo(['_id' => $entity->id]);
        }

        $user_id = null;
        $user = $entity->__get('from');
        if ($user instanceof User) {
            $user_id = $user->id;
            $this->_chats->userUpsert($user);
        }

        $repo->assign($entity);
        $repo->userId = $user_id;

        if (!$repo->save()) {
            \Yii::warning(['Shipping query save error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('Shipping query save error', $repo));
        }

        return true;
    }

    /**
     * Insert pre checkout query request into database
     *
     * @param PreCheckoutQuery $entity
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     */
    public function preCheckoutQueryRequestInsert(PreCheckoutQuery $entity): bool
    {
        $repo = PreCheckoutQueryRepo::findOne(['_id' => $entity->id]);
        if ($repo === null) {
            $repo = new PreCheckoutQueryRepo(['_id' => $entity->id]);
        }

        $user_id = null;
        $user = $entity->__get('from');
        if ($user instanceof User) {
            $user_id = $user->id;
            $this->_chats->userUpsert($user);
        }

        $repo->assign($entity);
        $repo->userId = $user_id;

        if (!$repo->save()) {
            \Yii::warning(['PreCheckout query save error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('PreCheckout query save error', $repo));
        }

        return true;
    }
}
