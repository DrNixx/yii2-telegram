<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\Request;
use onix\telegram\Telegram;
use onix\telegram\tests\support\FakeTransport;
use onix\telegram\exceptions\TelegramException;
use onix\telegram\WebhookManager;
use yii\httpclient\Client;

class WebhookManagerTest extends Unit
{
    private Telegram $_telegram;

    protected function _before(): void
    {
        parent::_before();
        $this->_telegram = new Telegram([
            'api_key' => '123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11',
            'bot_username' => 'testbot',
        ]);
    }

    private function makeManager(FakeTransport $transport, ?array $response = null): WebhookManager
    {
        if ($response !== null) {
            $transport->appendResponse($response);
        }
        $request = new Request([
            'telegram' => $this->_telegram,
            'client' => new Client(['transport' => $transport]),
            'limiter_enabled' => false,
        ]);
        return new WebhookManager($request);
    }

    public function testSetWebhookSucceeds(): void
    {
        $transport = new FakeTransport();
        $manager = $this->makeManager($transport, ['ok' => true, 'result' => true]);
        $response = $manager->setWebhook('https://example.com/hook');
        $this->assertTrue($response->isOk());
    }

    public function testSetWebhookThrowsOnEmptyUrl(): void
    {
        $manager = $this->makeManager(new FakeTransport());
        $this->expectException(TelegramException::class);
        $this->expectExceptionMessage('Hook url is empty!');
        $manager->setWebhook('');
    }

    public function testSetWebhookThrowsOnFailure(): void
    {
        $transport = new FakeTransport();
        $manager = $this->makeManager($transport, [
            'ok' => false,
            'error_code' => 400,
            'description' => 'Bad Request',
        ]);
        $this->expectException(TelegramException::class);
        $this->expectExceptionMessage('Webhook was not set!');
        $manager->setWebhook('https://example.com/hook');
    }

    public function testDeleteWebhookSucceeds(): void
    {
        $transport = new FakeTransport();
        $manager = $this->makeManager($transport, ['ok' => true, 'result' => true]);
        $response = $manager->deleteWebhook();
        $this->assertTrue($response->isOk());
    }

    public function testDeleteWebhookThrowsOnFailure(): void
    {
        $transport = new FakeTransport();
        $manager = $this->makeManager($transport, [
            'ok' => false,
            'error_code' => 400,
            'description' => 'Bad Request',
        ]);
        $this->expectException(TelegramException::class);
        $this->expectExceptionMessage('Webhook was not deleted!');
        $manager->deleteWebhook();
    }

    public function testTelegramDelegatesToWebhookManager(): void
    {
        $transport = new FakeTransport();
        $transport->appendResponse(['ok' => true, 'result' => true]);
        $request = $this->_telegram->getRequest();
        $prevClient = $request->client;
        $prevLimiter = $request->limiter_enabled;
        try {
            $request->client = new Client(['transport' => $transport]);
            $request->limiter_enabled = false;
            $response = $this->_telegram->setWebhook('https://example.com/hook');
            $this->assertTrue($response->isOk());
        } finally {
            $request->client = $prevClient;
            $request->limiter_enabled = $prevLimiter;
        }
    }
}
