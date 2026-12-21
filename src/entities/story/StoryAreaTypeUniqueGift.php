<?php

namespace onix\telegram\entities\story;

/**
 * Describes a story area pointing to a unique gift. Currently, a story can have at most 1 unique gift area.
 *
 * @link https://core.telegram.org/bots/api#storyareatypeuniquegift
 *
 * @property-read string $type Type of the area, always "unique_gift"
 * @property-read string $name Unique name of the gift
 */
class StoryAreaTypeUniqueGift extends StoryAreaType
{
    public function attributes(): array
    {
        return ['type', 'name'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'unique_gift';
        parent::__construct($config);
    }
}
