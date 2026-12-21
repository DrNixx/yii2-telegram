<?php

namespace onix\telegram\entities\story;

/**
 * Describes a story area pointing to an HTTP or tg:// link. Currently, a story can have up to 3 link areas.
 *
 * @link https://core.telegram.org/bots/api#storyareatypelink
 *
 * @property-read string $type Type of the area, always "link"
 * @property-read string $url HTTP or tg:// URL to be opened when the area is clicked
 */
class StoryAreaTypeLink extends StoryAreaType
{
    public function attributes(): array
    {
        return ['type', 'url'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'link';
        parent::__construct($config);
    }
}
