<?php

namespace onix\telegram\entities\messageOrigin;

use onix\telegram\entities\Entity;

class Factory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'user' => MessageOriginUser::class,
            'hidden_user' => MessageOriginHiddenUser::class,
            'chat' => MessageOriginChat::class,
            'channel' => MessageOriginChannel::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends MessageOrigin {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
