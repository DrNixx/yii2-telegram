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
 * @property-read int $rarityPerMille The number of unique gifts that receive this symbol for every 1000 gifts upgraded
 */
class UniqueGiftSymbol extends Entity
{
    public function attributes(): array
    {
        return ['name', 'sticker', 'rarityPerMille'];
    }

    protected function subEntities(): array
    {
        return ['sticker' => Sticker::class];
    }
}
