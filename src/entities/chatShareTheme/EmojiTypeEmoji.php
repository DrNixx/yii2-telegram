<?php

namespace onix\telegram\entities\chatShareTheme;

/**
 * Describes a Unicode emoji.
 *
 * @link https://core.telegram.org/bots/api#emojitypeemoji
 *
 * @property-read string $type Type, always "emoji"
 * @property-read string $emoji The emoji
 */
class EmojiTypeEmoji extends EmojiType
{
    public function attributes(): array
    {
        return ['type', 'emoji'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'emoji';
        parent::__construct($config);
    }
}
