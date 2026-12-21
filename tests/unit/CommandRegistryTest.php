<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\CommandRegistry;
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
}
