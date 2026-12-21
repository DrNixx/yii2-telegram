<?php

namespace onix\telegram\entities;

/**
 * Class User
 *
 * @link https://core.telegram.org/bots/api#user
 *
 * @property-read int $id Unique identifier for this user or bot
 * @property-read bool $isBot True, if this user is a bot
 * @property-read string $firstName User's or bot’s first name
 * @property-read string $lastName Optional. User's or bot’s last name
 * @property-read string $username Optional. User's or bot’s username
 * @property-read string $languageCode Optional. IETF language tag of the user's language
 * @property-read bool $isPremium Optional. True, if this user is a Telegram Premium user
 * @property-read bool $addedToAttachmentMenu Optional. True, if this user added the bot to the attachment menu
 * @property-read bool $hasTopicsEnabled Optional. True, if the user has enabled topics in direct messages
 * @property-read bool $allowsUsersToCreateTopics Optional. True, if the user allows other users to create topics
 * in direct messages
 * @property-read bool $canManageBots Optional. True, if the user is a bot that can manage other bots
 */
class User extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return [
            'id',
            'isBot',
            'firstName',
            'lastName',
            'username',
            'languageCode',
            'isPremium',
            'addedToAttachmentMenu',
            'hasTopicsEnabled',
            'allowsUsersToCreateTopics',
            'canManageBots',
        ];
    }
}
