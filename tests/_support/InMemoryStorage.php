<?php

namespace onix\telegram\tests\support;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Poll;
use onix\telegram\entities\Update;
use onix\telegram\models\Chat as ChatRepo;
use onix\telegram\models\Conversation as ConversationRepo;
use onix\telegram\models\TelegramUpdate as TelegramUpdateRepo;
use onix\telegram\storage\StorageInterface;
use yii\helpers\Json;

/**
 * In-memory storage implementation for tests (no database, no network).
 */
class InMemoryStorage implements StorageInterface
{
    public int $chatSearchCalls = 0;

    /** @var \onix\telegram\entities\Poll[] */
    public array $polls = [];

    /** @var array<int, TelegramUpdateRepo> */
    private array $_updates = [];

    /** @var ChatRepo[]|bool */
    public array|bool $chats = [];

    /** @var array<int, array<string, int>> */
    public array $requestCountResponses = [];

    /** @var array<int, array{0: string, 1: array<string, mixed>}> */
    public array $insertedRequests = [];

    public function conversationSelect(int $user_id, int $chat_id): ?ConversationRepo
    {
        return null;
    }

    public function conversationInsert(int $user_id, int $chat_id, string $command): bool
    {
        return true;
    }

    public function telegramUpdateSelect(?int $id = null): ?TelegramUpdateRepo
    {
        if ($id !== null) {
            return $this->_updates[$id] ?? null;
        }

        return reset($this->_updates) ?: null;
    }

    public function insertUpdateRequest(Update $update): bool
    {
        $repo = new TelegramUpdateRepo();
        $repo->_id = $update->updateId;
        $this->_updates[$update->updateId] = $repo;

        return true;
    }

    public function pollRequestInsert(Poll $entity): bool
    {
        $this->polls[] = $entity;

        return true;
    }

    public function chatSearch(array $select_chats_params): array|bool
    {
        $this->chatSearchCalls++;

        return $this->chats;
    }

    public function insertTelegramRequest(string $method, array $data): bool
    {
        $this->insertedRequests[] = [$method, $data];

        return true;
    }

    public function getTelegramRequestCount(int|string|null $chat_id = null, ?string $inline_message_id = null): array
    {
        if ($this->requestCountResponses !== []) {
            return array_shift($this->requestCountResponses);
        }

        return ['LIMIT_PER_SEC_ALL' => 0, 'LIMIT_PER_SEC' => 0, 'LIMIT_PER_MINUTE' => 0];
    }

    public function entityToJson(?Entity $entity, mixed $default = null): mixed
    {
        if ($entity === null) {
            return $default;
        }

        return Json::encode($entity);
    }

    public function entitiesArrayToJson(?array $entities, mixed $default = null): mixed
    {
        if ($entities === null) {
            return $default;
        }

        return Json::encode($entities);
    }
}
