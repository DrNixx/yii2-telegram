<?php

namespace onix\telegram\entities;

/**
 * Describes a video quality.
 *
 * @link https://core.telegram.org/bots/api#videoquality
 *
 * @property-read string $codec Codec used for the video
 * @property-read int $width Video width
 * @property-read int $height Video height
 * @property-read int|null $bitrate Optional. Bitrate of the video in bits per second
 */
class VideoQuality extends Entity
{
    public function attributes(): array
    {
        return ['codec', 'width', 'height', 'bitrate'];
    }
}
