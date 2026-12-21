<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\Chat;
use onix\telegram\entities\ExternalReplyInfo;
use onix\telegram\entities\ReplyParameters;
use onix\telegram\entities\Message;
use onix\telegram\entities\gifts\Gift;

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

    public function testSuggestedPostAndDirectMessagesFields(): void
    {
        $message = new Message([
            'message_id' => 1,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'supergroup', 'is_direct_messages' => true, 'parent_chat' => ['id' => 2, 'type' => 'channel', 'title' => 'News']],
            'external_reply' => [
                'origin' => ['type' => 'user', 'date' => 1700000000, 'sender_user' => ['id' => 1, 'first_name' => 'A']],
                'message_id' => 9,
            ],
            'direct_messages_topic' => ['id' => 7, 'user' => ['id' => 5, 'first_name' => 'Bob']],
            'reply_to_checklist_task_id' => 3,
            'suggested_post_info' => ['price' => ['currency' => 'XTR', 'amount' => 10], 'state' => 'pending'],
            'suggested_post_approved' => ['price' => ['currency' => 'XTR', 'amount' => 10], 'send_date' => 1700000100],
            'suggested_post_paid' => ['currency' => 'XTR', 'amount' => 10],
            'suggested_post_refunded' => ['reason' => 'post_deleted'],
            'suggested_post_declined' => ['comment' => 'no'],
            'suggested_post_approval_failed' => ['price' => ['currency' => 'XTR', 'amount' => 10]],
        ]);

        self::assertTrue($message->chat->isDirectMessages);
        self::assertInstanceOf(Chat::class, $message->chat->parentChat);
        self::assertSame(2, $message->chat->parentChat->id);
        self::assertSame(9, $message->externalReply->messageId);
        self::assertSame(7, $message->directMessagesTopic->id);
        self::assertSame(3, $message->replyToChecklistTaskId);
        self::assertSame('pending', $message->suggestedPostInfo->state);
        self::assertSame(1700000100, $message->suggestedPostApproved->sendDate);
        self::assertSame(10, $message->suggestedPostPaid->amount);
        self::assertSame('post_deleted', $message->suggestedPostRefunded->reason);
        self::assertSame('no', $message->suggestedPostDeclined->comment);
        self::assertSame(10, $message->suggestedPostApprovalFailed->price->amount);

        $gift = new Gift([
            'id' => 'gift-1',
            'star_count' => 50,
            'sticker' => ['file_id' => 'f', 'file_unique_id' => 'u'],
            'publisher_chat' => ['id' => -100, 'type' => 'channel', 'title' => 'Gifts'],
        ]);

        self::assertInstanceOf(Chat::class, $gift->publisherChat);
        self::assertSame(-100, $gift->publisherChat->id);
    }
}
