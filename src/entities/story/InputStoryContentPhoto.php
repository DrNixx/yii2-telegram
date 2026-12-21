<?php

namespace onix\telegram\entities\story;

/**
 * Describes a photo to post as a story.
 *
 * @link https://core.telegram.org/bots/api#inputstorycontentphoto
 *
 * @property-read string $type Type of the content, always "photo"
 * @property-read string $photo The photo to post as a story
 */
class InputStoryContentPhoto extends InputStoryContent
{
    public function attributes(): array
    {
        return ['type', 'photo'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'photo';
        parent::__construct($config);
    }
}
