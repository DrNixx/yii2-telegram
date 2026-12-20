<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\Request;
use onix\telegram\Telegram;
use yii\base\InvalidConfigException;

class RequestInitializationTest extends Unit
{
    /** @var bool */
    private bool $_hadRequest = false;

    /** @var mixed */
    private $_originalRequest = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->_hadRequest = \Yii::$app->has('tgRequest');
        $this->_originalRequest = $this->_hadRequest ? \Yii::$app->get('tgRequest') : null;
    }

    protected function tearDown(): void
    {
        if ($this->_hadRequest) {
            \Yii::$app->set('tgRequest', $this->_originalRequest);
        } else {
            \Yii::$app->clear('tgRequest');
        }
        $this->_hadRequest = false;
        $this->_originalRequest = null;
        parent::tearDown();
    }

    public function testInitRejectsNonRequestComponent()
    {
        \Yii::$app->set('tgRequest', ['class' => Request::class]);

        $tg = new Telegram([
            'api_key' => '123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11',
            'bot_username' => 'testbot',
        ]);

        \Yii::$app->set('tgRequest', ['class' => \stdClass::class]);

        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage('The "tgRequest" component must be an instance of');

        $tg->init();
    }

    public function testInitSucceedsWithRequestComponent()
    {
        \Yii::$app->set('tgRequest', ['class' => Request::class]);

        $tg = new Telegram([
            'api_key' => '123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11',
            'bot_username' => 'testbot',
        ]);

        $tg->init();

        $this->assertInstanceOf(Request::class, $tg->getRequest());
        $this->assertSame($tg, $tg->getRequest()->telegram);
    }
}
