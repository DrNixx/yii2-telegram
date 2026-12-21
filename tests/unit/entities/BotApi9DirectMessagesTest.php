<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\ExternalReplyInfo;
use onix\telegram\entities\ReplyParameters;

class BotApi9DirectMessagesTest extends Unit
{
    public function testReplyParameters(): void
    {
        $params = new ReplyParameters([
            'message_id' => 10,
            'chat_id' => -100123,
            'allow_sending_without_reply' => true,
            'quote' => 'hello',
            'checklist_task_id' => 5,
            'quote_entities' => [['type' => 'bold', 'offset' => 0, 'length' => 5]],
        ]);

        self::assertSame(10, $params->messageId);
        self::assertSame(-100123, $params->chatId);
        self::assertTrue($params->allowSendingWithoutReply);
        self::assertSame(5, $params->checklistTaskId);
        self::assertSame('hello', $params->quote);
        self::assertCount(1, $params->quoteEntities);
    }

    public function testExternalReplyInfo(): void
    {
        $info = new ExternalReplyInfo([
            'origin' => ['type' => 'user', 'date' => 1700000000, 'sender_user' => ['id' => 1, 'first_name' => 'A']],
            'chat' => ['id' => 1, 'type' => 'private'],
            'message_id' => 2,
            'photo' => [['file_id' => 'p1', 'file_unique_id' => 'pu1', 'width' => 10, 'height' => 10]],
            'checklist' => ['title' => 'Tasks', 'tasks' => [['id' => 1, 'text' => 'Do it']]],
            'direct_messages_topic' => ['id' => 7],
        ]);

        self::assertSame(2, $info->messageId);
        self::assertSame(1, $info->origin->senderUser->id);
        self::assertCount(1, $info->photo);
        self::assertSame('Tasks', $info->checklist->title);
        self::assertSame(7, $info->directMessagesTopic->id);
    }
}
