<?php

namespace onix\telegram\entities;

/**
 * Describes a live photo.
 *
 * @link https://core.telegram.org/bots/api#livephoto
 *
 * @property-read PhotoSize[] $photo The photo
 * @property-read Video $video The video
 */
class LivePhoto extends Entity
{
    public function attributes(): array
    {
        return ['photo', 'video'];
    }

    protected function subEntities(): array
    {
        return [
            'photo' => [PhotoSize::class],
            'video' => Video::class,
        ];
    }
}
