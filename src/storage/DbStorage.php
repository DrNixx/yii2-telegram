<?php

namespace onix\telegram\storage;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Poll;
use onix\telegram\entities\Update;
use onix\telegram\models\Chat as ChatRepo;
use onix\telegram\models\Conversation as ConversationRepo;
use onix\telegram\models\TelegramUpdate as TelegramUpdateRepo;
use onix\telegram\Storage;
use yii\helpers\Json;

class DbStorage implements StorageInterface
{
    private ConversationRepository $_conversations;
    private RequestLimiterRepository $_requestLimiter;
    private PollRepository $_polls;

    public function __construct(
        ?ConversationRepository $conversations = null,
        ?RequestLimiterRepository $requestLimiter = null,
        ?PollRepository $polls = null
    ) {
        $this->_conversations = $conversations ?? new ConversationRepository();
        $this->_requestLimiter = $requestLimiter ?? new RequestLimiterRepository();
        $this->_polls = $polls ?? new PollRepository();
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

    public function insertTelegramRequest(string $method, array $data): bool
    {
        return $this->_requestLimiter->insertTelegramRequest($method, $data);
    }

    public function getTelegramRequestCount(?int $chat_id = null, ?string $inline_message_id = null): array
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

    // TODO: temporary delegations, to be moved into repositories in next sub-steps.
    public function telegramUpdateSelect(?int $id = null): ?TelegramUpdateRepo
    {
        return Storage::telegramUpdateSelect($id);
    }

    public function insertUpdateRequest(Update $update): bool
    {
        return Storage::insertUpdateRequest($update);
    }

    public function chatSearch(array $select_chats_params): array|bool
    {
        return Storage::chatSearch($select_chats_params);
    }
}
