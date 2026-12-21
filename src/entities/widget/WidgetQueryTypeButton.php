<?php

namespace onix\telegram\entities\widget;

/**
 * Describes a widget query triggered by a button.
 *
 * @link https://core.telegram.org/bots/api#widgetquerytypebutton
 */
class WidgetQueryTypeButton extends WidgetQueryType
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'button';
        parent::__construct($config);
    }
}
