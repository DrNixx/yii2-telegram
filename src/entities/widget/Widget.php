<?php

namespace onix\telegram\entities\widget;

use onix\telegram\entities\Entity;

/**
 * Describes a widget.
 *
 * @link https://core.telegram.org/bots/api#widget
 *
 * @property-read string $id Unique identifier of the widget
 * @property-read string $type Type of the widget
 * @property-read string|null $title Optional. Title of the widget
 * @property-read string|null $text Optional. Text of the widget
 * @property-read string|null $url Optional. URL of the widget
 */
class Widget extends Entity
{
    public function attributes(): array
    {
        return ['id', 'type', 'title', 'text', 'url'];
    }
}
