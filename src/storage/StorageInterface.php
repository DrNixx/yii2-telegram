<?php

namespace onix\telegram\storage;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Poll;
use onix\telegram\entities\Update;
use onix\telegram\models\Chat as ChatRepo;
use onix\telegram\models\Conversation as ConversationRepo;
use onix\telegram\models\TelegramUpdate as TelegramUpdateRepo;

interface StorageInterface
{
    public function conversationSelect(int $user_id, int $chat_id): ?ConversationRepo;

    public function conversationInsert(int $user_id, int $chat_id, string $command): bool;

    public function telegramUpdateSelect(?int $id = null): ?TelegramUpdateRepo;

    public function insertUpdateRequest(Update $update): bool;

    public function pollRequestInsert(Poll $entity): bool;

    /**
     * @param array<string, mixed> $select_chats_params
     * @return ChatRepo[]|bool
     */
    public function chatSearch(array $select_chats_params): array|bool;

    /**
     * @param array<string, mixed> $data
     */
    public function insertTelegramRequest(string $method, array $data): bool;

    /**
     * @return array<string, int>
     */
    public function getTelegramRequestCount(int|string|null $chat_id = null, ?string $inline_message_id = null): array;

    public function entityToJson(?Entity $entity, mixed $default = null): mixed;

    /**
     * @param Entity[]|null $entities
     */
    public function entitiesArrayToJson(?array $entities, mixed $default = null): mixed;
}
