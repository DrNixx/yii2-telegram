<?php

namespace onix\telegram\entities\rich;

use onix\telegram\entities\Entity;

/**
 * Describes a button inside rich text.
 *
 * @link https://core.telegram.org/bots/api#richtextbutton
 *
 * @property-read string $text Label text on the button
 * @property-read string|null $url Optional. HTTP URL to be opened when the button is pressed
 * @property-read string|null $callbackData Optional. Data to be sent in a callback query to the bot
 * @property-read string|null $iconCustomEmojiId Optional. Unique identifier of the custom emoji
 * @property-read string|null $style Optional. Style of the button
 */
class RichTextButton extends Entity
{
    public function attributes(): array
    {
        return ['text', 'url', 'callbackData', 'iconCustomEmojiId', 'style'];
    }
}
