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
 */
class UniqueGiftModel extends Entity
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
