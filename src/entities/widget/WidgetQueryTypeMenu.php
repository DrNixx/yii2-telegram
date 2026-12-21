<?php

namespace onix\telegram\entities\widget;

/**
 * Describes a widget query triggered by a menu item.
 *
 * @link https://core.telegram.org/bots/api#widgetquerytypemenu
 */
class WidgetQueryTypeMenu extends WidgetQueryType
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'menu';
        parent::__construct($config);
    }
}
