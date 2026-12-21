<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;

/**
 * Describes the backdrop used to render a unique gift.
 *
 * @link https://core.telegram.org/bots/api#uniquegiftbackdrop
 *
 * @property-read string $name Name of the backdrop
 * @property-read UniqueGiftBackdropColors $colors Colors of the backdrop
 * @property-read int $rarityPerMille The number of unique gifts that receive this backdrop for every 1000 gifts
 * upgraded
 */
class UniqueGiftBackdrop extends Entity
{
    public function attributes(): array
    {
        return ['name', 'colors', 'rarityPerMille'];
    }

    protected function subEntities(): array
    {
        return ['colors' => UniqueGiftBackdropColors::class];
    }
}
