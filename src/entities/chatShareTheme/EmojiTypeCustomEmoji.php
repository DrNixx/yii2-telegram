<?php

namespace onix\telegram\entities\chatShareTheme;

/**
 * Describes a custom emoji.
 *
 * @link https://core.telegram.org/bots/api#emojitypecustomemoji
 *
 * @property-read string $type Type, always "custom_emoji"
 * @property-read string $customEmojiId Identifier of the custom emoji
 */
class EmojiTypeCustomEmoji extends EmojiType
{
    public function attributes(): array
    {
        return ['type', 'customEmojiId'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'custom_emoji';
        parent::__construct($config);
    }
}
