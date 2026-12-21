<?php

namespace onix\telegram\entities\chatShareTheme;

use onix\telegram\entities\Entity;

/**
 * This object describes an emoji. Currently, it can be one of:
 * - {@see EmojiTypeEmoji EmojiTypeEmoji}
 * - {@see EmojiTypeCustomEmoji EmojiTypeCustomEmoji}
 *
 * @link https://core.telegram.org/bots/api#emojitype
 *
 * @property-read string $type Type of the emoji
 */
abstract class EmojiType extends Entity
{
    public function attributes(): array
    {
        return ['type'];
    }
}
