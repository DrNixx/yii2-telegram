<?php

namespace onix\telegram\storage;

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
use onix\telegram\models\CallbackQuery as CallbackQueryRepo;
use onix\telegram\models\Chat as ChatRepo;
use onix\telegram\models\ChatBoostRemoved as ChatBoostRemovedRepo;
use onix\telegram\models\ChatBoostUpdated as ChatBoostUpdatedRepo;
use onix\telegram\models\ChatJoinRequest as ChatJoinRequestRepo;
use onix\telegram\models\ChatMemberUpdated as ChatMemberUpdatedRepo;
use onix\telegram\models\ChosenInlineResult as ChosenInlineResultRepo;
use onix\telegram\models\EditedMessage as EditedMessageRepo;
use onix\telegram\models\InlineQuery as InlineQueryRepo;
use onix\telegram\models\Message as MessageRepo;
use onix\telegram\models\MessageReactionCountUpdated as MessageReactionCountUpdatedRepo;
use onix\telegram\models\MessageReactionUpdated as MessageReactionUpdatedRepo;
use onix\telegram\models\Poll as PollRepo;
use onix\telegram\models\PollAnswer as PollAnswerRepo;
use onix\telegram\models\PreCheckoutQuery as PreCheckoutQueryRepo;
use onix\telegram\models\ShippingQuery as ShippingQueryRepo;
use onix\telegram\models\TelegramUpdate as TelegramUpdateRepo;
use onix\telegram\models\User as TelegramUserRepo;
use onix\telegram\models\UserChat as UserChatRepo;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use yii\mongodb\Exception as MongoDbException;

class UpdateRepository
{
    use StorageHelpers;

    private ChatRepository $_chats;
    private MessageRepository $_messages;
    private PollRepository $_polls;

    public function __construct(
        ?ChatRepository $chats = null,
        ?MessageRepository $messages = null,
        ?PollRepository $polls = null
    ) {
        $this->_chats = $chats ?? new ChatRepository();
        $this->_messages = $messages ?? new MessageRepository($this->_chats);
        $this->_polls = $polls ?? new PollRepository($this->_chats);
    }

    /**
     * Fetch update(s) from DB
     *
     * @param int|null $id Check for unique update id
     *
     * @return TelegramUpdateRepo|null Fetched data or false if not connected
     */
    public function telegramUpdateSelect(?int $id = null): ?TelegramUpdateRepo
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
    private function telegramUpdateInsert(TelegramUpdateRepo $model): bool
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

    /**
     * @param ChatMemberUpdated $entity
     *
     * @return object|null
     *
     * @throws TelegramException
     */
    private function chatMemberUpdatedInsert(ChatMemberUpdated $entity): ?object
    {
        $chat = $entity->chat;
        $this->_chats->chatInsert($chat);

        $user = $entity->from;
        $this->_chats->userUpsert($user);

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
    private function chatBoostUpdatedRequestInsert(ChatBoostUpdated $entity): ?object
    {
        $chat = $entity->chat;
        $this->_chats->chatInsert($chat);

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
    private function chatBoostRemovedRequestInsert(ChatBoostRemoved $entity): ?object
    {
        $chat = $entity->chat;
        $this->_chats->chatInsert($chat);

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
    private function messageReactionUpdatedRequestInsert(MessageReactionUpdated $entity): ?object
    {
        $chat = $entity->chat;
        $this->_chats->chatInsert($chat);

        $user = $entity->user;
        if ($user) {
            $this->_chats->userUpsert($user);
        }

        $actorChat = $entity->actorChat;
        if ($actorChat) {
            $this->_chats->chatInsert($actorChat);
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

    private function messageReactionCountUpdatedRequestInsert(MessageReactionCountUpdated $entity): ?object
    {
        $chat = $entity->chat;
        $this->_chats->chatInsert($chat);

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
    private function chatJoinRequestInsert(ChatJoinRequest $entity): ?object
    {
        $chat = $entity->chat;
        $this->_chats->chatInsert($chat);

        $user = $entity->from;
        $this->_chats->userUpsert($user);

        $repo = new ChatJoinRequestRepo();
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
     * Insert request into database
     *
     * @param Update $update
     *
     * @return bool
     *
     * @throws TelegramException
     */
    public function insertUpdateRequest(Update $update): bool
    {
        $repo = new TelegramUpdateRepo();
        $repo->_id = $update->updateId;

        if (($message = $update->message) && $this->_messages->messageRequestInsert($message)) {
            $repo->chatId = $message->chat->id;
            $repo->messageId = $message->messageId;
        } elseif (($edited_message = $update->editedMessage) && $this->_messages->editedMessageRequestInsert($edited_message)) {
            $repo->chatId = $edited_message->chat->id;
            $repo->editedMessageId = $edited_message->editedMessageId;
        } elseif (($channel_post = $update->channelPost) && $this->_messages->messageRequestInsert($channel_post)) {
            $repo->chatId         = $channel_post->chat->id;
            $repo->channelPostId = $channel_post->messageId;
        } elseif (
            ($edited_channel_post = $update->editedChannelPost)
            && $this->_messages->editedMessageRequestInsert($edited_channel_post)
        ) {
            $repo->chatId = $edited_channel_post->chat->id;
            $repo->editedChannelPostId = $edited_channel_post->editedMessageId;
        } elseif (($inline_query = $update->inlineQuery) && $this->_messages->inlineQueryRequestInsert($inline_query)) {
            $repo->inlineQueryId = $inline_query->id;
        } elseif (
            ($chosen_inline_result = $update->chosenInlineResult) &&
            $this->_messages->chosenInlineResultRequestInsert($chosen_inline_result)
        ) {
            $repo->chosenInlineResultId = $chosen_inline_result->resultId;
        } elseif (($callback_query = $update->callbackQuery)) {
            $repo->callbackQueryId = $this->_messages->callbackQueryRequestInsert($callback_query);
        } elseif (($shipping_query = $update->shippingQuery) && $this->_messages->shippingQueryRequestInsert($shipping_query)) {
            $repo->shippingQueryId = $shipping_query->id;
        } elseif (
            ($pre_checkout_query = $update->preCheckoutQuery) &&
            $this->_messages->preCheckoutQueryRequestInsert($pre_checkout_query)
        ) {
            $repo->preCheckoutQueryId = $pre_checkout_query->id;
        } elseif (($poll = $update->poll) && $this->_polls->pollRequestInsert($poll)) {
            $repo->pollId = $poll->id;
        } elseif (($poll_answer = $update->pollAnswer)) {
            $repo->pollAnswerId = $this->_polls->pollAnswerRequestInsert($poll_answer);
        } elseif ($my_chat_member = $update->myChatMember) {
            $repo->myChatMemberId = $this->chatMemberUpdatedInsert($my_chat_member);
        } elseif ($chat_member = $update->chatMember) {
            $repo->chatMemberId = $this->chatMemberUpdatedInsert($chat_member);
        } elseif ($chat_join_request = $update->chatJoinRequest) {
            $repo->chatJoinRequestId = $this->chatJoinRequestInsert($chat_join_request);
        } elseif ($chat_boost_updated = $update->chatBoost) {
            $repo->chatBoostId = $this->chatBoostUpdatedRequestInsert($chat_boost_updated);
        } elseif ($chat_boost_removed = $update->removedChatBoost) {
            $repo->removedChatBoostId = $this->chatBoostRemovedRequestInsert($chat_boost_removed);
        } elseif (($business_connection = $update->businessConnection)) {
            $repo->businessConnectionId = $business_connection->id;
        } elseif (($business_message = $update->businessMessage) && $this->_messages->messageRequestInsert($business_message)) {
            $repo->chatId = $business_message->chat->id;
            $repo->messageId = $business_message->messageId;
        } elseif (($edited_business_message = $update->editedBusinessMessage) && $this->_messages->editedMessageRequestInsert($edited_business_message)) {
            $repo->chatId = $edited_business_message->chat->id;
            $repo->editedMessageId = $edited_business_message->editedMessageId;
        } elseif (($deleted_business_messages = $update->deletedBusinessMessages)) {
            $repo->deletedBusinessMessagesId = $deleted_business_messages->businessConnectionId;
        } elseif (($managed_bot = $update->managedBot)) {
            $repo->managedBotId = $managed_bot->bot->id;
        } elseif ($data = $update->messageReaction) {
            $repo->messageReactionId = $this->messageReactionUpdatedRequestInsert($data);
        } elseif ($guest_message = $update->guestMessage) {
            $repo->guestMessageInlineMessageId = $guest_message->inlineMessageId;
        } elseif ($subscription = $update->subscription) {
            $repo->subscriptionUserId = $subscription->user->id;
        } elseif ($stopped = $update->stoppedMessageGeneration) {
            if ($stopped->chat) {
                $repo->chatId = $stopped->chat->id;
            }
            $repo->messageId = $stopped->messageId;
        } elseif ($widget_query = $update->widgetQuery) {
            $repo->widgetQueryId = $widget_query->id;
        } elseif ($shared_widget_query = $update->sharedWidgetQuery) {
            $repo->sharedWidgetQueryId = $shared_widget_query->id;
        } elseif ($data = $update->messageReactionCount) {
            $repo->messageReactionCountId = $this->messageReactionCountUpdatedRequestInsert($data);
        } else {
            return false;
        }

        return $this->telegramUpdateInsert($repo);
    }
}
