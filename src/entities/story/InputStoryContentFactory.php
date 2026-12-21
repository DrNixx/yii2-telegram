<?php

namespace onix\telegram\entities\story;

use onix\telegram\entities\Entity;

class InputStoryContentFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'photo' => InputStoryContentPhoto::class,
            'video' => InputStoryContentVideo::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends InputStoryContent {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
