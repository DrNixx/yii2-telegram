<?php

namespace onix\telegram\entities;

/**
 * Describes a service message about the chat owner changing.
 *
 * @link https://core.telegram.org/bots/api#chatownerchanged
 *
 * @property-read User $newOwner The user who will become the new owner of the chat
 */
class ChatOwnerChanged extends Entity
{
    public function attributes(): array
    {
        return ['newOwner'];
    }

    protected function subEntities(): array
    {
        return ['newOwner' => User::class];
    }
}
