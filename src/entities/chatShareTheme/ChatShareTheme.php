<?php

namespace onix\telegram\entities\chatShareTheme;

use onix\telegram\entities\Entity;

/**
 * Describes a chat share theme.
 *
 * @link https://core.telegram.org/bots/api#chatsharetheme
 *
 * @property-read string $id Unique identifier of the theme
 * @property-read string $title Title of the theme
 * @property-read EmojiType $emoji Emoji of the theme
 * @property-read ChatShareThemeBackdrop $backdrop Backdrop of the theme
 * @property-read bool|null $isDark Optional. True, if the theme is dark
 */
class ChatShareTheme extends Entity
{
    public function attributes(): array
    {
        return ['id', 'title', 'emoji', 'backdrop', 'isDark'];
    }

    protected function subEntities(): array
    {
        return [
            'emoji' => EmojiTypeFactory::class,
            'backdrop' => ChatShareThemeBackdrop::class,
        ];
    }
}
