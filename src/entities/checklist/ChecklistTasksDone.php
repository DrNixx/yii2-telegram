<?php

namespace onix\telegram\entities\checklist;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Message;

/**
 * Describes a service message about tasks added to a checklist.
 *
 * @link https://core.telegram.org/bots/api#checklisttasksdone
 *
 * @property-read Message|null $checklistMessage Optional. Message containing the checklist whose tasks were marked
 * as done or not done
 * @property-read int[]|null $markedAsDoneTaskIds Optional. Identifiers of the tasks that were marked as done
 * @property-read int[]|null $markedAsNotDoneTaskIds Optional. Identifiers of the tasks that were marked as not done
 */
class ChecklistTasksDone extends Entity
{
    public function attributes(): array
    {
        return ['checklistMessage', 'markedAsDoneTaskIds', 'markedAsNotDoneTaskIds'];
    }

    protected function subEntities(): array
    {
        return ['checklistMessage' => Message::class];
    }
}
