<?php

namespace onix\telegram\entities\ephemeral;

use onix\telegram\entities\Entity;

/**
 * Describes parameters of an ephemeral message.
 *
 * @link https://core.telegram.org/bots/api#ephemeralmessageparameters
 *
 * @property-read int|null $receiverUserId Optional. Identifier of the user who will receive the ephemeral message
 * @property-read string|null $callbackQueryId Optional. Identifier of the callback query to answer
 * @property-read bool|null $replaceCallbackQueryMessage Optional. Pass True to replace the message the callback
 * query was sent from
 */
class EphemeralMessageParameters extends Entity
{
    public function attributes(): array
    {
        return ['receiverUserId', 'callbackQueryId', 'replaceCallbackQueryMessage'];
    }
}
