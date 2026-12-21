<?php

namespace onix\telegram;

use MongoDB\BSON\UTCDateTime;
use onix\telegram\entities\CallbackQuery;
use onix\telegram\entities\Chat;
use onix\telegram\entities\chatBoost\ChatBoostRemoved;
use onix\telegram\entities\chatBoost\ChatBoostUpdated as ChatBoostUpdated;
use onix\telegram\entities\ChatJoinRequest;
use onix\telegram\entities\ChatMemberUpdated;
use onix\telegram\entities\ChosenInlineResult;
use onix\telegram\entities\EditedChannelPost;
use onix\telegram\entities\EditedMessage;
use onix\telegram\entities\Entity;
use onix\telegram\entities\InlineQuery;
use onix\telegram\entities\Message;
use onix\telegram\entities\payments\PreCheckoutQuery;
use onix\telegram\entities\payments\ShippingQuery;
use onix\telegram\entities\Poll;
use onix\telegram\entities\PollAnswer;
use onix\telegram\entities\reaction\MessageReactionCountUpdated;
use onix\telegram\entities\reaction\MessageReactionUpdated;
use onix\telegram\entities\Update;
use onix\telegram\entities\User;
use onix\telegram\exceptions\TelegramException;
use onix\telegram\storage\DbStorage;
use onix\telegram\models\CallbackQuery as CallbackQueryRepo;
use onix\telegram\models\Chat as ChatRepo;
use onix\telegram\models\ChatBoostRemoved as ChatBoostRemovedRepo;
use onix\telegram\models\ChatBoostUpdated as ChatBoostUpdatedRepo;
use onix\telegram\models\ChatJoinRequest as ChatJoinRequestRepo;
use onix\telegram\models\ChatMemberUpdated as ChatMemberUpdatedRepo;
use onix\telegram\models\ChosenInlineResult as ChosenInlineResultRepo;
use onix\telegram\models\Conversation as ConversationRepo;
use onix\telegram\models\EditedMessage as EditedMessageRepo;
use onix\telegram\models\InlineQuery as InlineQueryRepo;
use onix\telegram\models\Message as MessageRepo;
use onix\telegram\models\MessageReactionCountUpdated as MessageReactionCountUpdatedRepo;
use onix\telegram\models\MessageReactionUpdated as MessageReactionUpdatedRepo;
use onix\telegram\models\Poll as PollRepo;
use onix\telegram\models\PollAnswer as PollAnswerRepo;
use onix\telegram\models\PreCheckoutQuery as PreCheckoutQueryRepo;
use onix\telegram\models\RequestLimiter;
use onix\telegram\models\ShippingQuery as ShippingQueryRepo;
use onix\telegram\models\TelegramUpdate as TelegramUpdateRepo;
use onix\telegram\models\User as TelegramUserRepo;
use onix\telegram\models\UserChat as UserChatRepo;
use yii\db\BaseActiveRecord;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use yii\mongodb\Exception as MongoDbException;

class Storage
{
    /**
     * Telegram class object
     *
     * @var Telegram
     */
    protected static Telegram $telegram;

    /**
     * Fetch message(s) from DB
     *
     * @param int|null $limit Limit the number of messages to fetch
     *
     * @return MessageRepo[] Fetched data or false if not connected

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function selectMessages(?int $limit = null): array
    {
        return (new DbStorage())->selectMessages($limit);
    }

    protected static function getRepoError(string $msg, BaseActiveRecord $repo): string
    {
        $result = $msg;
        if (YII_DEBUG) {
            $result .= ': ' . print_r($repo->errors, true);
        }

        return $result;
    }

    /**
     * Convert from unix timestamp to timestamp
     *
     * @param int|null $time Unix timestamp (if empty, current timestamp is used)
     *
     * @return UTCDateTime|null
     */
    protected static function getTimestamp(?int $time = null): ?UTCDateTime
    {
        return $time ? new UTCDateTime($time * 1000) : null;
    }

    /**
     * Convert array of Entity items to a JSON array
     *
     * @param Entity|null $entity
     * @param mixed|null $default
     *
     * @return mixed
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function entityToJson(?Entity $entity, mixed $default = null): mixed
    {
        return (new DbStorage())->entityToJson($entity, $default);
    }

    /**
     * Convert array of Entity items to a JSON array
     *
     * @param Entity[]|null $entities
     * @param mixed|null $default
     *
     * @return mixed
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function entitiesArrayToJson(?array $entities, mixed $default = null): mixed
    {
        return (new DbStorage())->entitiesArrayToJson($entities, $default);
    }

    //<editor-fold desc="*** Conversation ***">

    /**
     * @param int $user_id
     * @param int $chat_id
     *
     * @return ConversationRepo|null
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function conversationSelect(int $user_id, int $chat_id): ?ConversationRepo
    {
        return (new DbStorage())->conversationSelect($user_id, $chat_id);
    }

    /**
     * @param int $user_id
     * @param int $chat_id
     * @param string $command
     *
     * @return bool
     *
     * @throws \Exception
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function conversationInsert(int $user_id, int $chat_id, string $command): bool
    {
        return (new DbStorage())->conversationInsert($user_id, $chat_id, $command);
    }
    //</editor-fold>

    //<editor-fold desc="*** TelegramUpdate ***">
    /**
     * Fetch update(s) from DB
     *
     * @param int|null $id Check for unique update id
     *
     * @return TelegramUpdateRepo|null Fetched data or false if not connected
     */
    public static function telegramUpdateSelect(?int $id = null): ?TelegramUpdateRepo
    {
        $query = TelegramUpdateRepo::find();
        if ($id !== null) {
            $query->andWhere(['_id' => $id]);
        } else {
            $query->orderBy(['_id' => SORT_DESC]);
        }

        $model = $query->one();

        return $model instanceof TelegramUpdateRepo ? $model : null;
    }

    /**
     * Insert entry to telegram_update table
     *
     * @param TelegramUpdateRepo $model
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     */
    protected static function telegramUpdateInsert(TelegramUpdateRepo $model): bool
    {
        if (count($model->dirtyAttributes) <= 1) {
            throw new TelegramException('All update fields is null');
        }

        $result = $model->save();
        if (!$result) {
            \Yii::warning(['Insert updates error', $model], 'telegram');
            if (YII_DEBUG) {
                throw new TelegramException(self::getRepoError('Insert updates error', $model));
            }
        }

        return $result;
    }
    //</editor-fold>


    /**
     * @param ChatMemberUpdated $entity
     *
     * @return object|null
     *
     * @throws TelegramException
     */
    private static function chatMemberUpdatedInsert(ChatMemberUpdated $entity): ?object
    {
        $chat = $entity->chat;
        self::chatInsert($chat);

        $user = $entity->from;
        self::userUpsert($user);

        $repo = new ChatMemberUpdatedRepo();
        $repo->assign($entity);
        $repo->chatId = $entity->chat->id;
        $repo->userId = $entity->from->id;
        $repo->date = self::getTimestamp($entity->date) ?? new UTCDateTime();

        $result = $repo->save();
        if (!$result) {
            \Yii::warning(['Insert updates error', $repo], 'telegram');
            return null;
        }

        return $repo->_id;
    }

    /**
     * @param ChatBoostUpdated $entity
     * @return object|null
     * @throws TelegramException
     */
    private static function chatBoostUpdatedRequestInsert(ChatBoostUpdated $entity): ?object
    {
        $chat = $entity->chat;
        self::chatInsert($chat);

        $repo = new ChatBoostUpdatedRepo();
        $repo->assign($entity);
        $repo->chatId = $entity->chat->id;

        $result = $repo->save();
        if (!$result) {
            \Yii::warning(['Insert updates error', $repo], 'telegram');
            return null;
        }

        return $repo->_id;
    }

    /**
     * @param ChatBoostRemoved $entity
     * @return object|null
     * @throws TelegramException
     */
    private static function chatBoostRemovedRequestInsert(ChatBoostRemoved $entity): ?object
    {
        $chat = $entity->chat;
        self::chatInsert($chat);

        $repo = new ChatBoostRemovedRepo();
        $repo->assign($entity);
        $repo->chatId = $entity->chat->id;
        $repo->removeDate = self::getTimestamp($entity->removeDate) ?? new UTCDateTime();

        $result = $repo->save();
        if (!$result) {
            \Yii::warning(['Insert updates error', $repo], 'telegram');
            return null;
        }

        return $repo->_id;
    }

    /**
     * @param MessageReactionUpdated $entity
     * @return object|null
     * @throws TelegramException
     */
    private static function messageReactionUpdatedRequestInsert(MessageReactionUpdated $entity): ?object
    {
        $chat = $entity->chat;
        self::chatInsert($chat);

        $user = $entity->user;
        if ($user) {
            self::userUpsert($user);
        }

        $actorChat = $entity->actorChat;
        if ($actorChat) {
            self::chatInsert($actorChat);
        }


        $repo = new MessageReactionUpdatedRepo();
        $repo->assign($entity);
        $repo->chatId = $chat->id;
        $repo->userId = $user?->id;
        $repo->actorChatId = $actorChat?->id;
        $repo->date = self::getTimestamp($entity->date) ?? new UTCDateTime();

        $result = $repo->save();
        if (!$result) {
            \Yii::warning(['Insert updates error', $repo], 'telegram');
            return null;
        }

        return $repo->_id;
    }

    private static function messageReactionCountUpdatedRequestInsert(MessageReactionCountUpdated $entity): ?object
    {
        $chat = $entity->chat;
        self::chatInsert($chat);

        $repo = new MessageReactionCountUpdatedRepo();
        $repo->assign($entity);
        $repo->chatId = $chat->id;
        $repo->date = self::getTimestamp($entity->date) ?? new UTCDateTime();

        $result = $repo->save();
        if (!$result) {
            \Yii::warning(['Insert updates error', $repo], 'telegram');
            return null;
        }

        return $repo->_id;
    }

    /**
     * @param ChatJoinRequest $entity
     *
     * @return object|null
     *
     * @throws TelegramException
     */
    private static function chatJoinRequestInsert(ChatJoinRequest $entity): ?object
    {
        $chat = $entity->chat;
        self::chatInsert($chat);

        $user = $entity->from;
        self::userUpsert($user);

        $repo = new ChatJoinRequestRepo();
        $repo->assign($entity);
        $repo->chatId = $entity->chat->id;
        $repo->userId = $entity->from->id;
        $repo->date = $entity->date;

        $result = $repo->save();
        if (!$result) {
            \Yii::warning(['Insert updates error', $repo], 'telegram');
            return null;
        }

        return $repo->_id;
    }

    //<editor-fold desc="*** User ***">
    /**
     * Insert users and save their connection to chats
     *
     * @param User $user
     * @param Chat|null $chat
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function userUpsert(User $user, ?Chat $chat = null): bool
    {
        return (new DbStorage())->userUpsert($user, $chat);
    }
    //</editor-fold>

    //<editor-fold desc="*** Chat ***">
    /**
     * Select Groups, Supergroups, Channels and/or single user Chats (also by ID or text)
     *
     * @param array<string, mixed> $select_chats_params
     *
     * @return ChatRepo[]|bool

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function chatSearch(array $select_chats_params): array|bool
    {
        return (new DbStorage())->chatSearch($select_chats_params);
    }

    /**
     * Insert chat
     *
     * @param Chat $chat
     * @param int|string|null $migrate_to_chat_id
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function chatInsert(Chat $chat, int|string|null $migrate_to_chat_id = null): bool
    {
        return (new DbStorage())->chatInsert($chat, $migrate_to_chat_id);
    }
    //</editor-fold>

    //<editor-fold desc="*** Update Request ***">
    /**
     * Insert request into database
     *
     * @param Update $update
     *
     * @return bool
     *
     * @throws TelegramException
     */
    public static function insertUpdateRequest(Update $update): bool
    {
        $repo = new TelegramUpdateRepo();
        $repo->_id = $update->updateId;

        if (($message = $update->message) && self::messageRequestInsert($message)) {
            $repo->chatId = $message->chat->id;
            $repo->messageId = $message->messageId;
        } elseif (($edited_message = $update->editedMessage) && self::editedMessageRequestInsert($edited_message)) {
            $repo->chatId = $edited_message->chat->id;
            $repo->editedMessageId = $edited_message->editedMessageId;
        } elseif (($channel_post = $update->channelPost) && self::messageRequestInsert($channel_post)) {
            $repo->chatId         = $channel_post->chat->id;
            $repo->channelPostId = $channel_post->messageId;
        } elseif (
            ($edited_channel_post = $update->editedChannelPost)
            && self::editedMessageRequestInsert($edited_channel_post)
        ) {
            $repo->chatId = $edited_channel_post->chat->id;
            $repo->editedChannelPostId = $edited_channel_post->editedMessageId;
        } elseif (($inline_query = $update->inlineQuery) && self::inlineQueryRequestInsert($inline_query)) {
            $repo->inlineQueryId = $inline_query->id;
        } elseif (
            ($chosen_inline_result = $update->chosenInlineResult) &&
            self::chosenInlineResultRequestInsert($chosen_inline_result)
        ) {
            $repo->chosenInlineResultId = $chosen_inline_result->resultId;
        } elseif (($callback_query = $update->callbackQuery)) {
            $repo->callbackQueryId = self::callbackQueryRequestInsert($callback_query);
        } elseif (($shipping_query = $update->shippingQuery) && self::shippingQueryRequestInsert($shipping_query)) {
            $repo->shippingQueryId = $shipping_query->id;
        } elseif (
            ($pre_checkout_query = $update->preCheckoutQuery) &&
            self::preCheckoutQueryRequestInsert($pre_checkout_query)
        ) {
            $repo->preCheckoutQueryId = $pre_checkout_query->id;
        } elseif (($poll = $update->poll) && self::pollRequestInsert($poll)) {
            $repo->pollId = $poll->id;
        } elseif (($poll_answer = $update->pollAnswer)) {
            $repo->pollAnswerId = self::pollAnswerRequestInsert($poll_answer);
        } elseif ($my_chat_member = $update->myChatMember) {
            $repo->myChatMemberId = self::chatMemberUpdatedInsert($my_chat_member);
        } elseif ($chat_member = $update->chatMember) {
            $repo->chatMemberId = self::chatMemberUpdatedInsert($chat_member);
        } elseif ($chat_join_request = $update->chatJoinRequest) {
            $repo->chatJoinRequestId = self::chatJoinRequestInsert($chat_join_request);
        } elseif ($chat_boost_updated = $update->chatBoost) {
            $repo->chatBoostId = self::chatBoostUpdatedRequestInsert($chat_boost_updated);
        } elseif ($chat_boost_removed = $update->removedChatBoost) {
            $repo->removedChatBoostId = self::chatBoostRemovedRequestInsert($chat_boost_removed);
        } elseif ($data = $update->messageReaction) {
            $repo->messageReactionId = self::messageReactionUpdatedRequestInsert($data);
        } elseif ($data = $update->messageReactionCount) {
            $repo->messageReactionCountId = self::messageReactionCountUpdatedRequestInsert($data);
        } else {
            return false;
        }

        return self::telegramUpdateInsert($repo);
    }

    /**
     * Insert Message request in db
     *
     * @param Message $entity
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function messageRequestInsert(Message $entity): bool
    {
        return (new DbStorage())->messageRequestInsert($entity);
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

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function editedMessageRequestInsert(EditedMessage|EditedChannelPost $entity): bool
    {
        return (new DbStorage())->editedMessageRequestInsert($entity);
    }

    /**
     * Insert inline query request into database
     *
     * @param InlineQuery $entity
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function inlineQueryRequestInsert(InlineQuery $entity): bool
    {
        return (new DbStorage())->inlineQueryRequestInsert($entity);
    }

    /**
     * Insert chosen inline result request into database
     *
     * @param ChosenInlineResult $entity
     *
     * @return string ID if the insert was successful
     *
     * @throws TelegramException

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function chosenInlineResultRequestInsert(ChosenInlineResult $entity): string
    {
        return (new DbStorage())->chosenInlineResultRequestInsert($entity);
    }

    /**
     * Insert callback query request into database
     *
     * @param CallbackQuery $entity
     *
     * @return string ID if the insert was successful
     *
     * @throws TelegramException

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function callbackQueryRequestInsert(CallbackQuery $entity): string
    {
        return (new DbStorage())->callbackQueryRequestInsert($entity);
    }

    /**
     * Insert shipping query request into database
     *
     * @param ShippingQuery $entity
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function shippingQueryRequestInsert(ShippingQuery $entity): bool
    {
        return (new DbStorage())->shippingQueryRequestInsert($entity);
    }

    /**
     * Insert pre checkout query request into database
     *
     * @param PreCheckoutQuery $entity
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function preCheckoutQueryRequestInsert(PreCheckoutQuery $entity): bool
    {
        return (new DbStorage())->preCheckoutQueryRequestInsert($entity);
    }

    /**
     * Insert poll request into database
     *
     * @param Poll $entity
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function pollRequestInsert(Poll $entity): bool
    {
        return (new DbStorage())->pollRequestInsert($entity);
    }

    /**
     * Insert poll answer request into database
     *
     * @param PollAnswer $poll_answer
     *
     * @return object ID if the insert was successful
     *
     * @throws TelegramException

     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function pollAnswerRequestInsert(PollAnswer $poll_answer): object
    {
        return (new DbStorage())->pollAnswerRequestInsert($poll_answer);
    }
    //</editor-fold>

    //<editor-fold desc="*** Telegram Request ***">
    /**
     * Insert Telegram API request in db
     *
     * @param string $method
     * @param array<string, mixed> $data
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function insertTelegramRequest(string $method, array $data): bool
    {
        return (new DbStorage())->insertTelegramRequest($method, $data);
    }

    /**
     * Get Telegram API request count for current chat / message
     *
     * @param int|null $chat_id
     * @param string|null $inline_message_id
     *
     * @return array<string, int> Array containing TOTAL and CURRENT fields or false on invalid arguments
     * @throws MongoDbException
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function getTelegramRequestCount(?int $chat_id = null, ?string $inline_message_id = null): array
    {
        return (new DbStorage())->getTelegramRequestCount($chat_id, $inline_message_id);
    }
    //</editor-fold>
}
