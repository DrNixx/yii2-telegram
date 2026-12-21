<?php

namespace onix\telegram\entities\widget;

use onix\telegram\entities\Entity;
use onix\telegram\entities\User;

/**
 * Describes a shared widget query.
 *
 * @link https://core.telegram.org/bots/api#sharedwidgetquery
 *
 * @property-read string $id Unique identifier of the query
 * @property-read WidgetQueryType $type Type of the query
 * @property-read User $user User that sent the query
 * @property-read string|null $data Optional. Data of the query
 */
class SharedWidgetQuery extends Entity
{
    public function attributes(): array
    {
        return ['id', 'type', 'user', 'data'];
    }

    protected function subEntities(): array
    {
        return [
            'type' => WidgetQueryTypeFactory::class,
            'user' => User::class,
        ];
    }
}
