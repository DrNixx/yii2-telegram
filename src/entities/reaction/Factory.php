<?php

namespace onix\telegram\entities\reaction;

use onix\telegram\entities\Entity;

class Factory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'emoji' => ReactionTypeEmoji::class,
            'custom_emoji' => ReactionTypeCustomEmoji::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends ReactionType {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
