<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\CommandRegistry;
use onix\telegram\entities\Update;
use onix\telegram\Telegram;

class CommandRegistryTest extends Unit
{
    public function testCommandObjectsAreCached()
    {
        /** @var Telegram $tg */
        /** @noinspection PhpUndefinedFieldInspection */
        $tg = \Yii::$app->get('telegram');
        $registry = new CommandRegistry($tg);

        $first = $registry->getCommandObject('genericmessage');
        $this->assertNotNull($first);
        $second = $registry->getCommandObject('genericmessage');
        $this->assertSame($first, $second);
    }

    public function testResetDropsCachedCommands()
    {
        /** @var Telegram $tg */
        /** @noinspection PhpUndefinedFieldInspection */
        $tg = \Yii::$app->get('telegram');
        $registry = new CommandRegistry($tg);

        $first = $registry->getCommandObject('genericmessage');
        $this->assertNotNull($first);
        $registry->reset();
        $second = $registry->getCommandObject('genericmessage');
        $this->assertNotNull($second);
        $this->assertNotSame($first, $second);
    }

    public function testConfigChangeDropsCommandObjects()
    {
        /** @var Telegram $tg */
        /** @noinspection PhpUndefinedFieldInspection */
        $tg = \Yii::$app->get('telegram');
        $tg->clearCommandsConfig();
        $registry = $tg->getCommandRegistry();

        try {
            $first = $registry->getCommandObject('genericmessage');
            $this->assertNotNull($first);

            $tg->setCommandConfig('genericmessage', ['foo' => 'bar']);

            $second = $registry->getCommandObject('genericmessage');
            $this->assertNotNull($second);
            $this->assertNotSame($first, $second);
            $this->assertSame('bar', $second->getConfig('foo'));
        } finally {
            $tg->clearCommandsConfig();
        }
    }

    public function testAddNamespaceInvalidatesCache()
    {
        /** @var Telegram $tg */
        /** @noinspection PhpUndefinedFieldInspection */
        $tg = \Yii::$app->get('telegram');
        $original = $tg->commandsNamespaces;
        $registry = new CommandRegistry($tg);

        try {
            $before = $registry->getCommandsList();
            $this->assertNotEmpty($before);

            $registry->addNamespace('onix\\telegram\\commands', true);

            $after = $registry->getCommandsList();
            $this->assertNotEmpty($after);
        } finally {
            $tg->commandsNamespaces = $original;
            $registry->reset();
        }
    }

    public function testAdminCommandsAreFilteredPerUpdate(): void
    {
        $tg = new Telegram([
            'api_key' => '123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11',
            'bot_username' => 'testbot',
        ]);
        $tg->enableAdmin(42);
        $registry = new CommandRegistry($tg);

        $this->setCurrentUpdate($tg, $this->messageUpdate(1, 42));
        $this->assertNotNull($registry->getCommandObject('sendtoall'), 'admin must see admin commands');

        $this->setCurrentUpdate($tg, $this->messageUpdate(2, 7));
        $this->assertNull($registry->getCommandObject('sendtoall'), 'non-admin must not get cached admin commands');
        $this->assertArrayNotHasKey('sendtoall', $registry->getCommandsList());

        $this->setCurrentUpdate($tg, $this->messageUpdate(3, 42));
        $this->assertNotNull($registry->getCommandObject('sendtoall'), 'admin commands return for the next admin update');
    }

    public function testCommandObjectsAreBoundToCurrentUpdate(): void
    {
        $tg = new Telegram([
            'api_key' => '123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11',
            'bot_username' => 'testbot',
        ]);
        $registry = new CommandRegistry($tg);

        $first = $this->messageUpdate(1, 7);
        $this->setCurrentUpdate($tg, $first);
        $command = $registry->getCommandObject('genericmessage');
        $this->assertNotNull($command);
        $this->assertSame($first, $command->getUpdate());

        $second = $this->messageUpdate(2, 8);
        $this->setCurrentUpdate($tg, $second);
        $command = $registry->getCommandObject('genericmessage');
        $this->assertNotNull($command);
        $this->assertSame($second, $command->getUpdate());
    }

    private function messageUpdate(int $updateId, int $userId): Update
    {
        return new Update([
            'update_id' => $updateId,
            'message' => [
                'message_id' => $updateId,
                'from' => ['id' => $userId, 'first_name' => 'User'],
                'date' => 1,
                'chat' => ['id' => $userId, 'type' => 'private'],
                'text' => '/sendtoall',
            ],
        ]);
    }

    private function setCurrentUpdate(Telegram $tg, Update $update): void
    {
        $property = new \ReflectionProperty(Telegram::class, 'update');
        $property->setValue($tg, $update);
    }
}
