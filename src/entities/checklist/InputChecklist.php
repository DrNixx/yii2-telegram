<?php

namespace onix\telegram\entities\checklist;

use onix\telegram\entities\Entity;
use onix\telegram\entities\MessageEntity;

/**
 * Describes a checklist to create.
 *
 * @link https://core.telegram.org/bots/api#inputchecklist
 *
 * @property-read string $title Title of the checklist
 * @property-read MessageEntity[]|null $titleEntities Optional. Special entities that appear in the checklist title
 * @property-read InputChecklistTask[] $tasks List of tasks in the checklist
 * @property-read bool|null $othersCanAddTasks Optional. True, if users other than the creator of the checklist can
 * add tasks to the checklist
 * @property-read bool|null $othersCanMarkTasksAsDone Optional. True, if users other than the creator of the checklist
 * can mark tasks as done or not done
 */
class InputChecklist extends Entity
{
    public function attributes(): array
    {
        return ['title', 'titleEntities', 'tasks', 'othersCanAddTasks', 'othersCanMarkTasksAsDone'];
    }

    protected function subEntities(): array
    {
        return [
            'titleEntities' => [MessageEntity::class],
            'tasks' => [InputChecklistTask::class],
        ];
    }
}
