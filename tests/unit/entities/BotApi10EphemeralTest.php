<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\BotCommand;
use onix\telegram\entities\BotSubscriptionUpdated;
use onix\telegram\entities\ChatFullInfo;
use onix\telegram\entities\community\Community;
use onix\telegram\entities\community\CommunityChatAdded;
use onix\telegram\entities\ephemeral\EphemeralMessageParameters;
use onix\telegram\entities\Message;
use onix\telegram\entities\Update;

class BotApi10EphemeralTest extends Unit
{
    public function testEphemeralMessageFields(): void
    {
        $message = new Message([
            'message_id' => 1,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'private'],
            'receiver_user' => ['id' => 42, 'first_name' => 'John'],
            'ephemeral_message_id' => 'eph-1',
            'community_chat_added' => [
                'community' => ['id' => 7, 'title' => 'Comm'],
                'chat' => ['id' => -100, 'type' => 'channel', 'title' => 'News'],
            ],
        ]);

        self::assertSame(42, $message->receiverUser->id);
        self::assertSame('eph-1', $message->ephemeralMessageId);
        self::assertInstanceOf(CommunityChatAdded::class, $message->communityChatAdded);
        self::assertSame(7, $message->communityChatAdded->community->id);

        $params = new EphemeralMessageParameters([
            'receiver_user_id' => 42,
            'callback_query_id' => 'cq-1',
            'replace_callback_query_message' => true,
        ]);
        self::assertSame(42, $params->receiverUserId);
        self::assertTrue($params->replaceCallbackQueryMessage);

        $command = new BotCommand(['command' => 'start', 'description' => 'Start', 'is_ephemeral' => true]);
        self::assertTrue($command->isEphemeral);
    }

    public function testCommunityAndSubscriptionFields(): void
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
            'community' => ['id' => 7, 'title' => 'Comm'],
        ]);
        self::assertInstanceOf(Community::class, $chat->community);

        $update = new Update([
            'update_id' => 1,
            'subscription' => [
                'user' => ['id' => 42, 'first_name' => 'John'],
                'is_enabled' => true,
            ],
        ]);
        self::assertInstanceOf(BotSubscriptionUpdated::class, $update->subscription);
        self::assertTrue($update->subscription->isEnabled);
    }
}
