<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Sticker;

/**
 * Describes the symbol that is used to make a unique gift.
 *
 * @link https://core.telegram.org/bots/api#uniquegiftsymbol
 *
 * @property-read string $name Name of the symbol
 * @property-read Sticker $sticker The sticker that represents the unique gift
 */
class UniqueGiftSymbol extends Entity
{
    public function attributes(): array
    {
        return ['name', 'sticker'];
    }

    protected function subEntities(): array
    {
        return ['sticker' => Sticker::class];
    }
}
