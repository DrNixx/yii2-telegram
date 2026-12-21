<?php

namespace onix\telegram\entities\checklist;

use onix\telegram\entities\Entity;
use onix\telegram\entities\MessageEntity;
use onix\telegram\entities\User;

/**
 * Describes a task in a checklist.
 *
 * @link https://core.telegram.org/bots/api#checklisttask
 *
 * @property-read int $id Unique identifier of the task
 * @property-read string $text Text of the task
 * @property-read MessageEntity[]|null $textEntities Optional. Special entities that appear in the task text
 * @property-read User|null $completedByUser Optional. User that completed the task
 * @property-read int|null $completionDate Optional. Point in time when the task was completed, in Unix time
 */
class ChecklistTask extends Entity
{
    public function attributes(): array
    {
        return ['id', 'text', 'textEntities', 'completedByUser', 'completionDate'];
    }

    protected function subEntities(): array
    {
        return [
            'textEntities' => [MessageEntity::class],
            'completedByUser' => User::class,
        ];
    }
}
