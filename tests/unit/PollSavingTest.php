<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\Telegram;
use onix\telegram\tests\support\FakeTransport;
use onix\telegram\tests\support\InMemoryStorage;
use yii\httpclient\Client;

class PollSavingTest extends Unit
{
    public function testPollIsSavedAfterSend(): void
    {
        /** @var Telegram $telegram */
        $telegram = \Yii::$app->get('telegram');
        $request = $telegram->getRequest();

        $prevStorage = $request->storage;
        $prevClient = $request->client;
        $prevLimiter = $request->limiter_enabled;
        $prevTelegramStorage = $telegram->storage;

        try {
            $storage = new InMemoryStorage();
            $transport = new FakeTransport();
            $transport->appendResponse([
                'ok' => true,
                'result' => [
                    'message_id' => 1,
                    'date' => 1700000000,
                    'chat' => ['id' => 123, 'type' => 'private'],
                    'poll' => [
                        'id' => 'poll-1',
                        'question' => 'Q?',
                        'options' => [
                            ['text' => 'A', 'voter_count' => 0],
                            ['text' => 'B', 'voter_count' => 0],
                        ],
                        'total_voter_count' => 0,
                        'is_closed' => false,
                        'is_anonymous' => true,
                        'type' => 'regular',
                        'allows_multiple_answers' => false,
                    ],
                ],
            ]);

            $request->storage = $storage;
            $telegram->storage = $storage;
            $request->limiter_enabled = false;
            $request->client = new Client(['transport' => $transport]);

            $response = $request->send('sendPoll', ['chat_id' => 123, 'question' => 'Q?', 'options' => ['A', 'B']]);

            $this->assertTrue($response->isOk());
            $this->assertCount(1, $storage->polls);
            $this->assertSame('poll-1', $storage->polls[0]->id);
        } finally {
            $request->storage = $prevStorage;
            $request->client = $prevClient;
            $request->limiter_enabled = $prevLimiter;
            $telegram->storage = $prevTelegramStorage;
        }
    }
}
