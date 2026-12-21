<?php

namespace onix\telegram\entities\widget;

use onix\telegram\entities\Entity;

/**
 * This object describes the type of a widget query. Currently, it can be one of:
 * - {@see WidgetQueryTypeButton WidgetQueryTypeButton}
 * - {@see WidgetQueryTypeMenu WidgetQueryTypeMenu}
 * - {@see WidgetQueryTypeWallet WidgetQueryTypeWallet}
 *
 * @link https://core.telegram.org/bots/api#widgetquerytype
 *
 * @property-read string $type Type of the query
 */
abstract class WidgetQueryType extends Entity
{
    public function attributes(): array
    {
        return ['type'];
    }
}
