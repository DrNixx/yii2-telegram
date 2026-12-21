<?php

namespace onix\telegram\entities\widget;

/**
 * Describes a wallet widget query.
 *
 * @link https://core.telegram.org/bots/api#widgetquerytypewallet
 */
class WidgetQueryTypeWallet extends WidgetQueryType
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'wallet';
        parent::__construct($config);
    }
}
