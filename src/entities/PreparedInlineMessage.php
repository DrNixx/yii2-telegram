<?php

namespace onix\telegram\entities;

/**
 * Describes an inline message to be sent by a user of a Mini App.
 *
 * @link https://core.telegram.org/bots/api#preparedinlinemessage
 *
 * @property-read string $id Unique identifier of the prepared message
 * @property-read int $expirationDate Expiration date of the prepared message, in Unix time. Expired prepared
 * messages can no longer be used
 */
class PreparedInlineMessage extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['id', 'expirationDate'];
    }
}
