<?php

namespace onix\telegram\entities\chatShareTheme;

use onix\telegram\entities\Entity;

class EmojiTypeFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'emoji' => EmojiTypeEmoji::class,
            'custom_emoji' => EmojiTypeCustomEmoji::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends EmojiType {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
