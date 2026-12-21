<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

class PaidMediaFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'preview' => PaidMediaPreview::class,
            'photo' => PaidMediaPhoto::class,
            'video' => PaidMediaVideo::class,
            'live_photo' => PaidMediaLivePhoto::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends PaidMedia {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
