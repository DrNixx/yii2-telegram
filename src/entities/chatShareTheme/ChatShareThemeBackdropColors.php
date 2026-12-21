<?php

namespace onix\telegram\entities\chatShareTheme;

use onix\telegram\entities\Entity;

/**
 * Describes the colors of a chat share theme backdrop.
 *
 * @link https://core.telegram.org/bots/api#chatsharethemebackdropcolors
 *
 * @property-read int $centerColor Center color in RGB format
 * @property-read int $edgeColor Edge color in RGB format
 * @property-read int $symbolColor Symbol color in RGB format
 * @property-read int $textColor Text color in RGB format
 */
class ChatShareThemeBackdropColors extends Entity
{
    public function attributes(): array
    {
        return ['centerColor', 'edgeColor', 'symbolColor', 'textColor'];
    }
}
