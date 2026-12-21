<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Sticker;

/**
 * Describes the model of a unique gift.
 *
 * @link https://core.telegram.org/bots/api#uniquegiftmodel
 *
 * @property-read string $name Name of the model
 * @property-read Sticker $sticker The sticker that represents the unique gift
 * @property-read int $rarityPerMille The number of unique gifts that receive this model for every 1000 gifts upgraded
 */
class UniqueGiftModel extends Entity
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
