<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\commands\Command;
use onix\telegram\entities\ServerResponse;
use onix\telegram\entities\Update;
use onix\telegram\Telegram;
use onix\telegram\UpdateRouter;
use onix\telegram\UpdateService;
use onix\telegram\tests\support\InMemoryStorage;

class UpdateServiceTest extends Unit
{
    public function testProcessRoutesRegistersAndExecutesUpdate(): void
    {
        $storage = new InMemoryStorage();
        $executed = [];
        $router = new UpdateRouter(static fn (string $name): ?Command => null);
        $service = new UpdateService($storage, $router, static function (string $command) use (&$executed): ServerResponse {
            $executed[] = $command;
            return new ServerResponse(['ok' => true, 'result' => true]);
        });
        $update = new Update(['update_id' => 1]);
        $response = $service->process($update);
        $this->assertTrue($response->isOk());
        $this->assertSame([Telegram::GENERIC_MESSAGE_COMMAND], $executed);
        $this->assertTrue($storage->telegramUpdateSelect(1) !== null);
    }

    public function testDuplicateUpdateIsSkipped(): void
    {
        $storage = new InMemoryStorage();
        $executed = [];
        $router = new UpdateRouter(static fn (string $name): ?Command => null);
        $service = new UpdateService($storage, $router, static function (string $command) use (&$executed): ServerResponse {
            $executed[] = $command;
            return new ServerResponse(['ok' => true, 'result' => true]);
        });
        $update = new Update(['update_id' => 1]);
        $service->process($update);
        $response = $service->process($update);
        $this->assertCount(1, $executed);
        $this->assertTrue($response->isOk());
        $service->process(new Update(['update_id' => 2]));
        $this->assertCount(2, $executed);
    }

    public function testExecutorReturnValueIsReturned(): void
    {
        $storage = new InMemoryStorage();
        $router = new UpdateRouter(static fn (string $name): ?Command => null);
        $expected = new ServerResponse(['ok' => true, 'result' => true]);
        $service = new UpdateService($storage, $router, static function (string $command) use ($expected): ServerResponse {
            return $expected;
        });
        $response = $service->process(new Update(['update_id' => 3]));
        $this->assertSame($expected, $response);
    }
}
