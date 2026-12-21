<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\BotFullInfo;
use onix\telegram\entities\Message;
use onix\telegram\entities\User;

class BotApi10GuestTest extends Unit
{
    public function testGuestMessageFields(): void
    {
        $message = new Message([
            'message_id' => 1,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'private'],
            'guest_bot_caller_user' => ['id' => 42, 'first_name' => 'Guest'],
            'guest_bot_caller_chat' => ['id' => -100, 'type' => 'supergroup', 'title' => 'Chat'],
            'guest_query_id' => 'gq-1',
        ]);

        self::assertInstanceOf(User::class, $message->guestBotCallerUser);
        self::assertSame(42, $message->guestBotCallerUser->id);
        self::assertSame(-100, $message->guestBotCallerChat->id);
        self::assertSame('gq-1', $message->guestQueryId);
    }

    public function testUserSupportsGuestQueries(): void
    {
        $user = new BotFullInfo(['id' => 1, 'first_name' => 'Bot', 'supports_guest_queries' => true]);
        self::assertTrue($user->supportsGuestQueries);
    }
}
