<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Video;

/**
 * The paid media is a video.
 *
 * @link https://core.telegram.org/bots/api#paidmediavideo
 *
 * @property-read string $type Type of the paid media, always "video"
 * @property-read Video $video The video
 */
class PaidMediaVideo extends PaidMedia
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['type', 'video'];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'video' => Video::class,
        ];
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
