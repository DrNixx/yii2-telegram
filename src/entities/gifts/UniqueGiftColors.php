<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;

/**
 * Contains the colors of a unique gift.
 *
 * @link https://core.telegram.org/bots/api#uniquegiftcolors
 *
 * @property-read int $modelCustomEmojiId Custom emoji identifier of the model
 * @property-read int $symbolCustomEmojiId Custom emoji identifier of the symbol
 * @property-read int $lightThemeMainColor Main color used in the light theme
 * @property-read int $lightThemeOtherColor Secondary color used in the light theme
 * @property-read int $darkThemeMainColor Main color used in the dark theme
 * @property-read int $darkThemeOtherColor Secondary color used in the dark theme
 */
class UniqueGiftColors extends Entity
{
    public function attributes(): array
    {
        return [
            'modelCustomEmojiId',
            'symbolCustomEmojiId',
            'lightThemeMainColor',
            'lightThemeOtherColor',
            'darkThemeMainColor',
            'darkThemeOtherColor',
        ];
    }
}
