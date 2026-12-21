<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\exceptions\TelegramException;
use onix\telegram\Request;
use onix\telegram\Telegram;
use yii\httpclient\Client;
use yii\httpclient\Response;
use yii\httpclient\Transport;

class RequestSendTest extends Unit
{
    public function testCurrentActionIsResetAfterInvalidResponse(): void
    {
        /** @var Telegram $telegram */
        $telegram = \Yii::$app->get('telegram');

        $client = new Client([
            'transport' => new class extends Transport {
                /**
                 * @inheritdoc
                 * @return Response
                 */
                public function send($request)
                {
                    $response = new Response();
                    $response->client = $request->client;
                    $response->setHeaders(['http-code' => 200]);
                    $response->setFormat(Client::FORMAT_JSON);
                    $response->setData(null);

                    return $response;
                }
            },
        ]);

        $request = new Request([
            'telegram' => $telegram,
            'client' => $client,
            'limiter_enabled' => false,
        ]);

        try {
            $request->send('setWebhook', ['url' => 'https://example.com']);
            $this->fail('Expected TelegramException for invalid response');
        } catch (TelegramException) {
            // expected
        }

        $this->assertNull($request->getCurrentAction());
    }

    public function testSendRejectsUnknownAction(): void
    {
        /** @var Telegram $telegram */
        $telegram = \Yii::$app->get('telegram');

        $request = new Request([
            'telegram' => $telegram,
            'limiter_enabled' => false,
        ]);

        $this->expectException(TelegramException::class);
        $this->expectExceptionMessage('The action "nonexistent" doesn\'t exist!');

        $request->send('nonexistent', ['x' => 'y']);
    }
}
