<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\exceptions\TelegramException;
use onix\telegram\RequestLimiterGuard;
use onix\telegram\tests\support\InMemoryStorage;

class RequestLimiterGuardTest extends Unit
{
    public function testDisabledLimiterDoesNothing(): void
    {
        $storage = new InMemoryStorage();
        $sleeps = [];
        $guard = new RequestLimiterGuard($storage, function (int $us) use (&$sleeps): void {
            $sleeps[] = $us;
        });

        $guard->setLimiter(false);
        $guard->limit('sendMessage', ['chat_id' => 1]);

        $this->assertSame([], $sleeps);
        $this->assertSame([], $storage->insertedRequests);
    }

    public function testLimiterWaitsAndInsertsWhenOverLimit(): void
    {
        $storage = new InMemoryStorage();
        $storage->requestCountResponses = [
            ['LIMIT_PER_SEC_ALL' => 0, 'LIMIT_PER_SEC' => 1, 'LIMIT_PER_MINUTE' => 0],
            ['LIMIT_PER_SEC_ALL' => 0, 'LIMIT_PER_SEC' => 0, 'LIMIT_PER_MINUTE' => 0],
        ];
        $sleeps = [];
        $guard = new RequestLimiterGuard($storage, function (int $us) use (&$sleeps): void {
            $sleeps[] = $us;
        });

        $guard->setLimiter(true, ['interval' => 0.5]);
        $guard->limit('sendMessage', ['chat_id' => 1]);

        $this->assertSame([500000], $sleeps);
        $this->assertCount(1, $storage->insertedRequests);
        $this->assertSame('sendMessage', $storage->insertedRequests[0][0]);
    }

    public function testLimiterThrowsOnTimeout(): void
    {
        $storage = new InMemoryStorage();
        $storage->requestCountResponses = array_fill(0, 61, ['LIMIT_PER_SEC_ALL' => 0, 'LIMIT_PER_SEC' => 1, 'LIMIT_PER_MINUTE' => 0]);
        $sleeps = [];
        $guard = new RequestLimiterGuard($storage, function (int $us) use (&$sleeps): void {
            $sleeps[] = $us;
        });

        $guard->setLimiter(true, ['interval' => 0.001]);

        try {
            $guard->limit('sendMessage', ['chat_id' => 1]);
            $this->fail('Expected TelegramException was not thrown');
        } catch (TelegramException) {
            // expected
        }

        $this->assertCount(60, $sleeps);
        $this->assertSame([], $storage->insertedRequests);
    }

    public function testSetLimiterRejectsInvalidInterval(): void
    {
        $storage = new InMemoryStorage();
        $guard = new RequestLimiterGuard($storage);

        $this->expectException(TelegramException::class);
        $this->expectExceptionMessage('Interval must be a number and must be greater than zero!');

        $guard->setLimiter(true, ['interval' => 0]);
    }

    public function testSetLimiterUpdatesState(): void
    {
        $storage = new InMemoryStorage();
        $guard = new RequestLimiterGuard($storage);

        $guard->setLimiter(false, ['interval' => 2]);

        $this->assertFalse($guard->isEnabled());
        $this->assertSame(2.0, $guard->getInterval());
    }
}
