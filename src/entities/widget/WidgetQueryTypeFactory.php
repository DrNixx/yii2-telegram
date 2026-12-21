<?php

namespace onix\telegram\entities\widget;

use onix\telegram\entities\Entity;

class WidgetQueryTypeFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'button' => WidgetQueryTypeButton::class,
            'menu' => WidgetQueryTypeMenu::class,
            'wallet' => WidgetQueryTypeWallet::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends WidgetQueryType {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
