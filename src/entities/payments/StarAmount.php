<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

/**
 * Class StarAmount
 *
 * Describes an amount of Telegram Stars.
 *
 * @link https://core.telegram.org/bots/api#staramount
 *
 * @property-read int $amount Integer amount of Telegram Stars, rounded to 0
 * @property-read int|null $nanostarAmount Optional. The number of 1/1000000000 shares of Telegram Stars; from
 * -999999999 to 999999999
 */
class StarAmount extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['amount', 'nanostarAmount'];
    }
}
