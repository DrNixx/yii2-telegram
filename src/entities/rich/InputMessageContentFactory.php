<?php

namespace onix\telegram\entities\rich;

use onix\telegram\entities\Entity;

class InputMessageContentFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'text' => InputMessageContentText::class,
            'blocks' => InputMessageContentBlocks::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends InputMessageContent {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
