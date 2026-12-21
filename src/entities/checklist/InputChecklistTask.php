<?php

namespace onix\telegram\entities\checklist;

use onix\telegram\entities\Entity;
use onix\telegram\entities\MessageEntity;

/**
 * Describes a task to add to a checklist.
 *
 * @link https://core.telegram.org/bots/api#inputchecklisttask
 *
 * @property-read int $id Unique identifier of the task
 * @property-read string $text Text of the task
 * @property-read MessageEntity[]|null $textEntities Optional. Special entities that appear in the task text
 */
class InputChecklistTask extends Entity
{
    public function attributes(): array
    {
        return ['id', 'text', 'textEntities'];
    }

    protected function subEntities(): array
    {
        return ['textEntities' => [MessageEntity::class]];
    }
}
