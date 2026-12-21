<?php

namespace onix\telegram\entities;

/**
 * Describes a service message about a change in the bot's subscription.
 *
 * @link https://core.telegram.org/bots/api#botsubscriptionupdated
 *
 * @property-read User $user User whose subscription was updated
 * @property-read bool $isEnabled True, if the subscription is active
 */
class BotSubscriptionUpdated extends Entity
{
    public function attributes(): array
    {
        return ['user', 'isEnabled'];
    }

    protected function subEntities(): array
    {
        return ['user' => User::class];
    }
}
