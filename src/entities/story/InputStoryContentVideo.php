<?php

namespace onix\telegram\entities\story;

/**
 * Describes a video to post as a story.
 *
 * @link https://core.telegram.org/bots/api#inputstorycontentvideo
 *
 * @property-read string $type Type of the content, always "video"
 * @property-read string $video The video to post as a story
 * @property-read float|null $duration Optional. Duration of the video in seconds
 * @property-read float|null $coverFrameTimestamp Optional. Timestamp in seconds of the frame that will be used as
 * the static cover for the story
 * @property-read bool|null $isAnimation Optional. Pass True if the video has no sound
 */
class InputStoryContentVideo extends InputStoryContent
{
    public function attributes(): array
    {
        return ['type', 'video', 'duration', 'coverFrameTimestamp', 'isAnimation'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'video';
        parent::__construct($config);
    }
}
