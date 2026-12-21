<?php

namespace onix\telegram\entities;

/**
 * Describes a service message about paid messages being waived.
 *
 * @link https://core.telegram.org/bots/api#paidmessageswaived
 *
 * @property-read Chat|null $chat Optional. Chat where paid messages were waived
 * @property-read User|null $user Optional. User whose paid messages were waived
 */
class PaidMessagesWaived extends Entity
{
    public function attributes(): array
    {
        return ['chat', 'user'];
    }

    protected function subEntities(): array
    {
        return [
            'chat' => Chat::class,
            'user' => User::class,
        ];
    }
}
