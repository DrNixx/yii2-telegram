<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;

/**
 * Describes the background of a gift.
 *
 * @link https://core.telegram.org/bots/api#giftbackground
 *
 * @property-read int $centerColor Center color of the background in RGB format
 * @property-read int $edgeColor Edge color of the background in RGB format
 * @property-read int $textColor Text color of the background in RGB format
 */
class GiftBackground extends Entity
{
    public function attributes(): array
    {
        return ['centerColor', 'edgeColor', 'textColor'];
    }
}
