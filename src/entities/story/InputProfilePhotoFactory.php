<?php

namespace onix\telegram\entities\story;

use onix\telegram\entities\Entity;

class InputProfilePhotoFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'static' => InputProfilePhotoStatic::class,
            'animated' => InputProfilePhotoAnimated::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends InputProfilePhoto {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
