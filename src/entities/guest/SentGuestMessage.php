<?php

namespace onix\telegram\entities\guest;

use onix\telegram\entities\Entity;

/**
 * Describes a guest message sent by the bot.
 *
 * @link https://core.telegram.org/bots/api#sentguestmessage
 *
 * @property-read string|null $inlineMessageId Optional. Identifier of the sent inline message
 */
class SentGuestMessage extends Entity
{
    public function attributes(): array
    {
        return ['inlineMessageId'];
    }
}
