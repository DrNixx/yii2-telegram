<?php

namespace onix\telegram\entities\managedBot;

use onix\telegram\entities\Entity;
use onix\telegram\entities\User;

/**
 * This object contains information about a bot that was created by a user.
 *
 * @link https://core.telegram.org/bots/api#managedbotcreated
 *
 * @property-read User $bot Information about the bot
 */
class ManagedBotCreated extends Entity
{
    public function attributes(): array
    {
        return ['bot'];
    }

    protected function subEntities(): array
    {
        return ['bot' => User::class];
    }
}
