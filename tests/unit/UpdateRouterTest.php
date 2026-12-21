<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\commands\Command;
use onix\telegram\entities\Update;
use onix\telegram\Telegram;
use onix\telegram\UpdateRouter;

class UpdateRouterTest extends Unit
{
    public function testResolveCommandMessage(): void
    {
        $update = new Update(['update_id' => 1, 'message' => ['message_id' => 1, 'date' => 1, 'chat' => ['id' => 1, 'type' => 'private'], 'text' => '/start']]);
        $router = new UpdateRouter(fn (string $name): ?Command => null);
        $this->assertSame('start', $router->resolve($update));
    }

    public function testResolveStickerMessage(): void
    {
        $update = new Update(['update_id' => 1, 'message' => ['message_id' => 1, 'date' => 1, 'chat' => ['id' => 1, 'type' => 'private'], 'sticker' => ['file_id' => 'x', 'file_unique_id' => 'y', 'width' => 1, 'height' => 1, 'is_animated' => false, 'is_video' => false]]]);

        $command = new class extends Command {
            protected $usage = '/sticker';

            public function execute()
            {
                return null;
            }
        };
        $router = new UpdateRouter(fn (string $name): ?Command => $name === 'Sticker' ? $command : null);
        $this->assertSame('Sticker', $router->resolve($update));
    }

    public function testResolveUnknownMessageTypeReturnsGeneric(): void
    {
        $update = new Update(['update_id' => 1, 'message' => ['message_id' => 1, 'date' => 1, 'chat' => ['id' => 1, 'type' => 'private']]]);
        $router = new UpdateRouter(fn (string $name): ?Command => null);
        $this->assertSame(Telegram::GENERIC_MESSAGE_COMMAND, $router->resolve($update));
    }

    public function testResolveEmptyUpdateTypeReturnsGeneric(): void
    {
        $update = new Update(['update_id' => 2]);
        $router = new UpdateRouter(fn (string $name): ?Command => null);
        $this->assertSame(Telegram::GENERIC_MESSAGE_COMMAND, $router->resolve($update));
    }

    public function testGetCommandFromType(): void
    {
        $this->assertSame('Callbackquery', UpdateRouter::getCommandFromType('callback_query'));
        $this->assertSame('Inlinequery', UpdateRouter::getCommandFromType('inline_query'));
    }
}
