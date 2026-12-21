<?php

namespace onix\telegram\entities;

/**
 * Describes a service message about the chat owner leaving the chat.
 *
 * @link https://core.telegram.org/bots/api#chatownerleft
 *
 * @property-read User|null $newOwner Optional. The user that will be the new owner of the chat
 */
class ChatOwnerLeft extends Entity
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
