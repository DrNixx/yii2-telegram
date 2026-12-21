<?php

namespace onix\telegram\entities\rich;

use onix\telegram\entities\Entity;
use onix\telegram\entities\WebAppInfo;

/**
 * Describes a button of a rich message.
 *
 * @link https://core.telegram.org/bots/api#richmessagebutton
 *
 * @property-read string $text Label text on the button
 * @property-read string|null $url Optional. HTTP URL to be opened when the button is pressed
 * @property-read string|null $callbackData Optional. Data to be sent in a callback query to the bot
 * @property-read WebAppInfo|null $webApp Optional. Description of the Web App that will be launched
 * @property-read string|null $switchInlineQuery Optional. Inline query to be sent when the button is pressed
 * @property-read string|null $iconCustomEmojiId Optional. Unique identifier of the custom emoji
 * @property-read string|null $style Optional. Style of the button
 */
class RichMessageButton extends Entity
{
    public function attributes(): array
    {
        return ['text', 'url', 'callbackData', 'webApp', 'switchInlineQuery', 'iconCustomEmojiId', 'style'];
    }

    protected function subEntities(): array
    {
        return ['webApp' => WebAppInfo::class];
    }
}
