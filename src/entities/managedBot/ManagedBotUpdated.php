<?php

namespace onix\telegram\entities\managedBot;

use onix\telegram\entities\Entity;
use onix\telegram\entities\User;

/**
 * This object contains information about a managed bot update.
 *
 * @link https://core.telegram.org/bots/api#managedbotupdated
 *
 * @property-read User $user User that owns the managed bot
 * @property-read User $bot Information about the managed bot
 */
class ManagedBotUpdated extends Entity
{
    public function attributes(): array
    {
        return ['user', 'bot'];
    }

    protected function subEntities(): array
    {
        return [
            'user' => User::class,
            'bot' => User::class,
        ];
    }
}
