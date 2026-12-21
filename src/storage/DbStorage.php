<?php

namespace onix\telegram\storage;

use onix\telegram\entities\CallbackQuery;
use onix\telegram\entities\Chat;
use onix\telegram\entities\ChosenInlineResult;
use onix\telegram\entities\EditedChannelPost;
use onix\telegram\entities\EditedMessage;
use onix\telegram\entities\Entity;
use onix\telegram\entities\InlineQuery;
use onix\telegram\entities\Message;
use onix\telegram\entities\Poll;
use onix\telegram\entities\PollAnswer;
use onix\telegram\entities\User;
use onix\telegram\entities\Update;
use onix\telegram\entities\payments\PreCheckoutQuery;
use onix\telegram\entities\payments\ShippingQuery;
use onix\telegram\models\Conversation as ConversationRepo;
use onix\telegram\models\Message as MessageRepo;
use onix\telegram\models\TelegramUpdate as TelegramUpdateRepo;
use yii\helpers\Json;

class DbStorage implements StorageInterface
{
    private ChatRepository $_chats;
    private MessageRepository $_messages;
    private ConversationRepository $_conversations;
    private RequestLimiterRepository $_requestLimiter;
    private PollRepository $_polls;
    private UpdateRepository $_updates;

    public function __construct(
        ?ConversationRepository $conversations = null,
        ?RequestLimiterRepository $requestLimiter = null,
        ?ChatRepository $chats = null,
        ?PollRepository $polls = null,
        ?MessageRepository $messages = null,
        ?UpdateRepository $updates = null
    ) {
        $this->_chats = $chats ?? new ChatRepository();
        $this->_conversations = $conversations ?? new ConversationRepository();
        $this->_requestLimiter = $requestLimiter ?? new RequestLimiterRepository();
        $this->_polls = $polls ?? new PollRepository($this->_chats);
        $this->_messages = $messages ?? new MessageRepository($this->_chats);
        $this->_updates = $updates ?? new UpdateRepository($this->_chats, $this->_messages, $this->_polls);
    }

    public function conversationSelect(int $user_id, int $chat_id): ?ConversationRepo
    {
        return $this->_conversations->conversationSelect($user_id, $chat_id);
    }

    public function conversationInsert(int $user_id, int $chat_id, string $command): bool
    {
        return $this->_conversations->conversationInsert($user_id, $chat_id, $command);
    }

    public function pollRequestInsert(Poll $entity): bool
    {
        return $this->_polls->pollRequestInsert($entity);
    }

    public function pollAnswerRequestInsert(PollAnswer $poll_answer): object
    {
        return $this->_polls->pollAnswerRequestInsert($poll_answer);
    }

    public function insertTelegramRequest(string $method, array $data): bool
    {
        return $this->_requestLimiter->insertTelegramRequest($method, $data);
    }

    public function getTelegramRequestCount(int|string|null $chat_id = null, ?string $inline_message_id = null): array
    {
        return $this->_requestLimiter->getTelegramRequestCount($chat_id, $inline_message_id);
    }

    public function entityToJson(?Entity $entity, mixed $default = null): mixed
    {
        if ($entity === null) {
            return $default;
        }

        return Json::encode($entity);
    }

    /**
     * @param Entity[]|null $entities
     */
    public function entitiesArrayToJson(?array $entities, mixed $default = null): mixed
    {
        if ($entities === null) {
            return $default;
        }

        return Json::encode($entities);
    }

    public function telegramUpdateSelect(?int $id = null): ?TelegramUpdateRepo
    {
        return $this->_updates->telegramUpdateSelect($id);
    }

    public function insertUpdateRequest(Update $update): bool
    {
        return $this->_updates->insertUpdateRequest($update);
    }

    public function chatSearch(array $select_chats_params): array|bool
    {
        return $this->_chats->chatSearch($select_chats_params);
    }

    /**
     * @return MessageRepo[]
     */
    public function selectMessages(?int $limit = null): array
    {
        return $this->_messages->selectMessages($limit);
    }

    public function userUpsert(User $user, ?Chat $chat = null): bool
    {
        return $this->_chats->userUpsert($user, $chat);
    }

    public function chatInsert(Chat $chat, int|string|null $migrate_to_chat_id = null): bool
    {
        return $this->_chats->chatInsert($chat, $migrate_to_chat_id);
    }

    public function messageRequestInsert(Message $entity): bool
    {
        return $this->_messages->messageRequestInsert($entity);
    }

    public function editedMessageRequestInsert(EditedMessage|EditedChannelPost $entity): bool
    {
        return $this->_messages->editedMessageRequestInsert($entity);
    }

    public function inlineQueryRequestInsert(InlineQuery $entity): bool
    {
        return $this->_messages->inlineQueryRequestInsert($entity);
    }

    public function chosenInlineResultRequestInsert(ChosenInlineResult $entity): string
    {
        return $this->_messages->chosenInlineResultRequestInsert($entity);
    }

    public function callbackQueryRequestInsert(CallbackQuery $entity): string
    {
        return $this->_messages->callbackQueryRequestInsert($entity);
    }

    public function shippingQueryRequestInsert(ShippingQuery $entity): bool
    {
        return $this->_messages->shippingQueryRequestInsert($entity);
    }

    public function preCheckoutQueryRequestInsert(PreCheckoutQuery $entity): bool
    {
        return $this->_messages->preCheckoutQueryRequestInsert($entity);
    }
}
