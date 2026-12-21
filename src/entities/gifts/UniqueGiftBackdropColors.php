<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;

/**
 * Describes the colors used to render the backdrop of a unique gift.
 *
 * @link https://core.telegram.org/bots/api#uniquegiftbackdropcolors
 *
 * @property-read int $centerColor The color in the center of the backdrop in RGB format
 * @property-read int $edgeColor The color on the edges of the backdrop in RGB format
 * @property-read int $symbolColor The color to be applied to the symbol in RGB format
 * @property-read int $textColor The color for the text on the backdrop in RGB format
 */
class UniqueGiftBackdropColors extends Entity
{
    public function attributes(): array
    {
        return ['centerColor', 'edgeColor', 'symbolColor', 'textColor'];
    }
}
