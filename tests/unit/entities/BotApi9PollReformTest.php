<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\Message;
use onix\telegram\entities\poll\PollOptionAdded;
use onix\telegram\entities\poll\PollOptionDeleted;
use onix\telegram\entities\Poll;
use onix\telegram\entities\ReplyParameters;

class BotApi9PollReformTest extends Unit
{
    public function testPollReformFields(): void
    {
        $poll = new Poll([
            'id' => 'p1',
            'question' => 'Q?',
            'options' => [
                ['text' => 'A', 'voter_count' => 1, 'text_entities' => [['type' => 'bold', 'offset' => 0, 'length' => 1]]],
                ['text' => 'B', 'voter_count' => 2],
            ],
            'total_voter_count' => 3,
            'is_closed' => false,
            'is_anonymous' => true,
            'type' => 'quiz',
            'allows_multiple_answers' => false,
            'correct_option_ids' => [0, 1],
            'allows_revoting' => true,
            'shuffle_options' => true,
            'allow_adding_options' => true,
            'hide_results_until_closes' => true,
            'description' => 'Desc',
            'description_entities' => [['type' => 'italic', 'offset' => 0, 'length' => 4]],
        ]);

        self::assertSame([0, 1], $poll->correctOptionIds);
        self::assertTrue($poll->allowsRevoting);
        self::assertTrue($poll->allowAddingOptions);
        self::assertSame('Desc', $poll->description);
        self::assertCount(1, $poll->descriptionEntities);
        self::assertCount(1, $poll->options[0]->textEntities);

        $reply = new ReplyParameters(['message_id' => 1, 'poll_option_id' => 2]);
        self::assertSame(2, $reply->pollOptionId);
    }

    public function testMessagePollOptionFields(): void
    {
        $message = new Message([
            'message_id' => 1,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'private'],
            'reply_to_poll_option_id' => 1,
            'poll_option_added' => [
                'option_persistent_id' => 'opt-1',
                'option' => ['text' => 'New', 'voter_count' => 0],
            ],
            'poll_option_deleted' => ['option_persistent_id' => 'opt-2'],
        ]);

        self::assertSame(1, $message->replyToPollOptionId);
        self::assertInstanceOf(PollOptionAdded::class, $message->pollOptionAdded);
        self::assertSame('opt-1', $message->pollOptionAdded->optionPersistentId);
        self::assertSame('New', $message->pollOptionAdded->option->text);
        self::assertInstanceOf(PollOptionDeleted::class, $message->pollOptionDeleted);
        self::assertSame('opt-2', $message->pollOptionDeleted->optionPersistentId);
    }
}
