<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\Request;
use onix\telegram\storage\StorageInterface;
use onix\telegram\tests\support\InMemoryStorage;
use onix\telegram\Telegram;

class StorageInjectionTest extends Unit
{
    public function testRequestUsesInjectedStorage(): void
    {
        /** @var Telegram $telegram */
        $telegram = \Yii::$app->get('telegram');
        $storage = new InMemoryStorage();
        $request = new Request([
            'telegram' => $telegram,
            'storage' => $storage,
            'limiter_enabled' => false,
        ]);

        $results = $request->sendToActiveChats('sendMessage', ['text' => 'hi'], ['users' => true]);

        $this->assertSame([], $results);
        $this->assertSame(1, $storage->chatSearchCalls);
    }

    public function testTelegramGetStorageReturnsInjectedStorage(): void
    {
        /** @var Telegram $telegram */
        $telegram = \Yii::$app->get('telegram');
        $storage = new InMemoryStorage();

        $previous = $telegram->storage;
        try {
            $telegram->storage = $storage;
            $this->assertSame($storage, $telegram->getStorage());
        } finally {
            $telegram->storage = $previous;
        }
    }
}
