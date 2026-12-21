<?php

namespace onix\telegram\entities\story;

use onix\telegram\entities\AreaPosition;
use onix\telegram\entities\Entity;

/**
 * Describes a clickable area on a story media.
 *
 * @link https://core.telegram.org/bots/api#storyarea
 *
 * @property-read AreaPosition $position Position of the area
 * @property-read StoryAreaType $type Type of the area
 */
class StoryArea extends Entity
{
    public function attributes(): array
    {
        return ['position', 'type'];
    }

    protected function subEntities(): array
    {
        return [
            'position' => AreaPosition::class,
            'type' => StoryAreaTypeFactory::class,
        ];
    }
}
