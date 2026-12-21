<?php

namespace onix\telegram\entities\story;

use onix\telegram\entities\Entity;

class StoryAreaTypeFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'location' => StoryAreaTypeLocation::class,
            'suggested_reaction' => StoryAreaTypeSuggestedReaction::class,
            'link' => StoryAreaTypeLink::class,
            'weather' => StoryAreaTypeWeather::class,
            'unique_gift' => StoryAreaTypeUniqueGift::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends StoryAreaType {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
