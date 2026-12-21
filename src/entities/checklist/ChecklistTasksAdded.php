<?php

namespace onix\telegram\entities\checklist;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Message;

/**
 * Describes a service message about tasks added to a checklist.
 *
 * @link https://core.telegram.org/bots/api#checklisttasksadded
 *
 * @property-read Message|null $checklistMessage Optional. Message containing the checklist to which the tasks were
 * added
 * @property-read ChecklistTask[] $tasks List of tasks added to the checklist
 */
class ChecklistTasksAdded extends Entity
{
    public function attributes(): array
    {
        return ['checklistMessage', 'tasks'];
    }

    protected function subEntities(): array
    {
        return [
            'checklistMessage' => Message::class,
            'tasks' => [ChecklistTask::class],
        ];
    }
}
