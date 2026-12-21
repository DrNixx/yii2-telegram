<?php

namespace onix\telegram\entities;

/**
 * Describes a service message about message generation being stopped.
 *
 * @link https://core.telegram.org/bots/api#messagegenerationstopped
 *
 * @property-read Chat|null $chat Optional. Chat of the stopped message
 * @property-read int|null $messageId Optional. Identifier of the stopped message
 */
class MessageGenerationStopped extends Entity
{
    public function attributes(): array
    {
        return ['chat', 'messageId'];
    }

    protected function subEntities(): array
    {
        return ['chat' => Chat::class];
    }
}
