<?php

namespace onix\telegram\entities\business;

use onix\telegram\entities\Entity;
use onix\telegram\entities\User;

/**
 * Describes the connection of the bot with a business account.
 *
 * @link https://core.telegram.org/bots/api#businessconnection
 *
 * @property-read string $id Unique identifier of the business connection
 * @property-read User $user Business account user that created the business connection
 * @property-read int $userChatId Identifier of a private chat with the user who created the business connection
 * @property-read int $date Date the connection was established in Unix time
 * @property-read BusinessBotRights|null $rights Optional. Rights of the business bot
 * @property-read bool $isEnabled True, if the connection is active
 */
class BusinessConnection extends Entity
{
    public function attributes(): array
    {
        return ['id', 'user', 'userChatId', 'date', 'rights', 'isEnabled'];
    }

    protected function subEntities(): array
    {
        return [
            'user' => User::class,
            'rights' => BusinessBotRights::class,
        ];
    }
}
