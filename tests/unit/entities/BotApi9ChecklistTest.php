<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\checklist\Checklist;
use onix\telegram\entities\checklist\ChecklistTask;
use onix\telegram\entities\checklist\ChecklistTasksAdded;
use onix\telegram\entities\checklist\ChecklistTasksDone;
use onix\telegram\entities\Message;

class BotApi9ChecklistTest extends Unit
{
    public function testChecklistMessageFields(): void
    {
        $message = new Message([
            'message_id' => 1,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'private'],
            'checklist' => [
                'title' => 'Tasks',
                'tasks' => [
                    ['id' => 1, 'text' => 'First'],
                    ['id' => 2, 'text' => 'Second', 'completed_by_user' => ['id' => 42, 'first_name' => 'John']],
                ],
                'others_can_add_tasks' => true,
            ],
            'checklist_tasks_done' => [
                'marked_as_done_task_ids' => [1],
                'marked_as_not_done_task_ids' => [2],
            ],
            'checklist_tasks_added' => [
                'tasks' => [
                    ['id' => 3, 'text' => 'Third'],
                ],
            ],
        ]);

        self::assertInstanceOf(Checklist::class, $message->checklist);
        self::assertCount(2, $message->checklist->tasks);
        self::assertInstanceOf(ChecklistTask::class, $message->checklist->tasks[0]);
        self::assertTrue($message->checklist->othersCanAddTasks);
        self::assertSame(42, $message->checklist->tasks[1]->completedByUser->id);
        self::assertInstanceOf(ChecklistTasksDone::class, $message->checklistTasksDone);
        self::assertSame([1], $message->checklistTasksDone->markedAsDoneTaskIds);
        self::assertInstanceOf(ChecklistTasksAdded::class, $message->checklistTasksAdded);
        self::assertSame('Third', $message->checklistTasksAdded->tasks[0]->text);
    }
}
