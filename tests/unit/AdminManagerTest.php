<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\AdminManager;
use onix\telegram\entities\Update;
use onix\telegram\Telegram;

class AdminManagerTest extends Unit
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

    private function manager(): AdminManager
    {
        return new AdminManager($this->_telegram);
    }

    public function testEnableAdminAddsSingleAdmin(): void
    {
        $manager = $this->manager();
        $manager->enableAdmin(1);
        $manager->enableAdmin('2');
        $manager->enableAdmin(1); // already present, no duplicate
        $this->assertSame([1, 2], $manager->getAdminList());
    }

    public function testEnableAdminRejectsInvalidValue(): void
    {
        $manager = $this->manager();
        $manager->enableAdmin('a string?');
        $this->assertSame([], $manager->getAdminList());
    }

    public function testEnableAdminsAddsList(): void
    {
        $manager = $this->manager();
        $manager->enableAdmins([1, 2, 3]);
        $this->assertSame([1, 2, 3], $manager->getAdminList());
    }

    public function testIsAdminWithExplicitUserId(): void
    {
        $manager = $this->manager();
        $manager->enableAdmin(42);
        $this->assertTrue($manager->isAdmin(42));
        $this->assertFalse($manager->isAdmin(43));
        $this->assertFalse($manager->isAdmin(null));
    }

    public function testIsAdminFromMessageUpdate(): void
    {
        $manager = $this->manager();
        $manager->enableAdmin(42);
        $update = new Update([
            'update_id' => 1,
            'message' => [
                'message_id' => 1,
                'from' => ['id' => 42, 'first_name' => 'Admin'],
                'date' => 1,
                'chat' => ['id' => 1, 'type' => 'private'],
                'text' => '/start',
            ],
        ]);
        $this->assertTrue($manager->isAdmin(null, $update));
    }

    public function testIsAdminFromCallbackQueryUpdate(): void
    {
        $manager = $this->manager();
        $manager->enableAdmin(42);
        $update = new Update([
            'update_id' => 1,
            'callback_query' => [
                'id' => 'q1',
                'from' => ['id' => 42, 'first_name' => 'Admin'],
                'data' => 'x',
            ],
        ]);
        $this->assertTrue($manager->isAdmin(null, $update));
    }

    public function testIsAdminFromEditedMessageUpdate(): void
    {
        $manager = $this->manager();
        $manager->enableAdmin(42);
        $update = new Update([
            'update_id' => 1,
            'edited_message' => [
                'message_id' => 1,
                'from' => ['id' => 42, 'first_name' => 'Admin'],
                'date' => 1,
                'chat' => ['id' => 1, 'type' => 'private'],
                'text' => '/start',
            ],
        ]);
        $this->assertTrue($manager->isAdmin(null, $update));
    }

    public function testIsAdminReturnsFalseForNonAdmin(): void
    {
        $manager = $this->manager();
        $manager->enableAdmin(42);
        $update = new Update([
            'update_id' => 1,
            'message' => [
                'message_id' => 1,
                'from' => ['id' => 99, 'first_name' => 'User'],
                'date' => 1,
                'chat' => ['id' => 1, 'type' => 'private'],
                'text' => '/start',
            ],
        ]);
        $this->assertFalse($manager->isAdmin(null, $update));
    }

    public function testTelegramDelegatesToAdminManager(): void
    {
        $this->_telegram->enableAdmin(7);
        $this->assertSame([7], $this->_telegram->getAdminList());
        $this->assertTrue($this->_telegram->isAdmin(7));
    }
}
