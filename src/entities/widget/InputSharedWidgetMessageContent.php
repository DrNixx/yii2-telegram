<?php

namespace onix\telegram\entities\widget;

use onix\telegram\entities\Entity;

/**
 * Describes the content of a shared widget message to be sent.
 *
 * @link https://core.telegram.org/bots/api#inputsharedwidgetmessagecontent
 *
 * @property-read string $type Type of the content
 * @property-read Widget|null $widget Optional. Widget to be shown
 * @property-read string|null $data Optional. Data of the content
 */
class InputSharedWidgetMessageContent extends Entity
{
    public function attributes(): array
    {
        return ['type', 'widget', 'data'];
    }

    protected function subEntities(): array
    {
        return ['widget' => Widget::class];
    }
}
