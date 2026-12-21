<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\BotFullInfo;
use onix\telegram\entities\ChatFullInfo;
use onix\telegram\entities\ChatJoinRequest;
use onix\telegram\entities\User;

class BotApi10JoinRequestTest extends Unit
{
    public function testJoinRequestQueryFields(): void
    {
        $request = new ChatJoinRequest([
            'chat' => ['id' => -100, 'type' => 'supergroup', 'title' => 'Group'],
            'from' => ['id' => 42, 'first_name' => 'John'],
            'user_chat_id' => 42,
            'date' => 1700000000,
            'query_id' => 'jrq-1',
        ]);

        self::assertSame('jrq-1', $request->queryId);

        $user = new BotFullInfo(['id' => 1, 'first_name' => 'Bot', 'supports_join_request_queries' => true]);
        self::assertTrue($user->supportsJoinRequestQueries);
    }

    public function testChatFullInfoGuardBot(): void
    {
        $chat = new ChatFullInfo([
            'id' => -100,
            'type' => 'channel',
            'accepted_gift_types' => [
                'unlimited_gifts' => false,
                'limited_gifts' => false,
                'unique_gifts' => false,
                'premium_subscription' => false,
            ],
            'guard_bot' => ['id' => 99, 'first_name' => 'Guard', 'username' => 'guard_bot'],
        ]);

        self::assertInstanceOf(User::class, $chat->guardBot);
        self::assertSame('guard_bot', $chat->guardBot->username);
    }
}
