<?php

namespace onix\telegram;

use onix\telegram\entities\CallbackQuery;
use onix\telegram\entities\Chat;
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
use onix\telegram\entities\Update;
use onix\telegram\entities\User;
use onix\telegram\storage\DbStorage;
use onix\telegram\models\Conversation as ConversationRepo;
use onix\telegram\models\Message as MessageRepo;
use onix\telegram\models\TelegramUpdate as TelegramUpdateRepo;
use onix\telegram\models\Chat as ChatRepo;
use yii\mongodb\Exception as MongoDbException;

class Storage
{
    /**
     * Fetch message(s) from DB
     *
     * @param int|null $limit Limit the number of messages to fetch
     *
     * @return MessageRepo[] Fetched data or false if not connected
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function selectMessages(?int $limit = null): array
    {
        return (new DbStorage())->selectMessages($limit);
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

    /**
     * Fetch update(s) from DB
     *
     * @param int|null $id Check for unique update id
     *
     * @return TelegramUpdateRepo|null Fetched data or false if not connected
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function telegramUpdateSelect(?int $id = null): ?TelegramUpdateRepo
    {
        return (new DbStorage())->telegramUpdateSelect($id);
    }

    /**
     * Insert users and save their connection to chats
     *
     * @param User $user
     * @param Chat|null $chat
     *
     * @return bool If the insert was successful
     *
     * @throws \onix\telegram\exceptions\TelegramException
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function userUpsert(User $user, ?Chat $chat = null): bool
    {
        return (new DbStorage())->userUpsert($user, $chat);
    }

    /**
     * Select Groups, Supergroups, Channels and/or single user Chats (also by ID or text)
     *
     * @param array<string, mixed> $select_chats_params
     *
     * @return ChatRepo[]|bool
     *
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
     * @throws \onix\telegram\exceptions\TelegramException
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function chatInsert(Chat $chat, int|string|null $migrate_to_chat_id = null): bool
    {
        return (new DbStorage())->chatInsert($chat, $migrate_to_chat_id);
    }

    /**
     * Insert request into database
     *
     * @param Update $update
     *
     * @return bool
     *
     * @throws \onix\telegram\exceptions\TelegramException
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function insertUpdateRequest(Update $update): bool
    {
        return (new DbStorage())->insertUpdateRequest($update);
    }

    /**
     * Insert Message request in db
     *
     * @param Message $entity
     *
     * @return bool If the insert was successful
     *
     * @throws \onix\telegram\exceptions\TelegramException
     *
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
     * @throws \onix\telegram\exceptions\TelegramException
     * @throws \Exception
     *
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
     * @throws \onix\telegram\exceptions\TelegramException
     *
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
     * @throws \onix\telegram\exceptions\TelegramException
     *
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
     * @throws \onix\telegram\exceptions\TelegramException
     *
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
     * @throws \onix\telegram\exceptions\TelegramException
     *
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
     * @throws \onix\telegram\exceptions\TelegramException
     *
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
     * @throws \onix\telegram\exceptions\TelegramException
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
     * @throws \onix\telegram\exceptions\TelegramException
     *
     * @deprecated Use StorageInterface / DbStorage instead.
     */
    public static function pollAnswerRequestInsert(PollAnswer $poll_answer): object
    {
        return (new DbStorage())->pollAnswerRequestInsert($poll_answer);
    }

    /**
     * Insert Telegram API request in db
     *
     * @param string $method
     * @param array<string, mixed> $data
     *
     * @return bool If the insert was successful
     *
     * @throws \onix\telegram\exceptions\TelegramException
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
}
