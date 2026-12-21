<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;

class OwnedGiftFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'regular' => OwnedGiftRegular::class,
            'unique' => OwnedGiftUnique::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends OwnedGift {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
