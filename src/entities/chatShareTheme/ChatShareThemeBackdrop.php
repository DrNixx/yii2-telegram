<?php

namespace onix\telegram\entities\chatShareTheme;

use onix\telegram\entities\Entity;

/**
 * Describes a backdrop of a chat share theme.
 *
 * @link https://core.telegram.org/bots/api#chatsharethemebackdrop
 *
 * @property-read string $name Name of the backdrop
 * @property-read ChatShareThemeBackdropColors $colors Colors of the backdrop
 * @property-read int $rarityPerMille The number of themes that receive this backdrop for every 1000 themes
 */
class ChatShareThemeBackdrop extends Entity
{
    public function attributes(): array
    {
        return ['name', 'colors', 'rarityPerMille'];
    }

    protected function subEntities(): array
    {
        return ['colors' => ChatShareThemeBackdropColors::class];
    }
}
