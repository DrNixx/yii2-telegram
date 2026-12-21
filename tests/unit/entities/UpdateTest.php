<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\Update;
use onix\telegram\entities\business\BusinessConnection;
use onix\telegram\entities\business\BusinessMessagesDeleted;
use onix\telegram\entities\gifts\Gift;
use onix\telegram\entities\managedBot\ManagedBotUpdated;
use onix\telegram\entities\guest\SentGuestMessage;
use onix\telegram\entities\widget\WidgetQuery;
use yii\helpers\Json;

class UpdateTest extends Unit
{
    public function testUpdateCast()
    {
        $json = '{
            "update_id":137809336,
            "message":{
                "message_id":4479,
                "from":{"id":123,"first_name":"John","username":"MJohn"},
                "chat":{"id":-123,"title":"MyChat","type":"group"},
                "date":1449092987,
                "reply_to_message":{
                    "message_id":11,
                    "from":{"id":121,"first_name":"Myname","username":"mybot"},
                    "chat":{"id":-123,"title":"MyChat","type":"group"},
                    "date":1449092984,
                    "text":"type some text"
                },
                "text":"some text"
            }
        }';

        $struct = Json::decode($json, true);
        $update = new Update($struct);

        $array_string_after = Json::decode($update->toJson(), true);
        self::assertEquals($struct, $array_string_after);
    }

    public function testGiftMessageFixture()
    {
        $json = file_get_contents(codecept_data_dir() . 'updates/message_gift.json');
        self::assertNotFalse($json);

        $update = new Update(Json::decode($json, true));

        self::assertSame('message', $update->getUpdateType());
        $message = $update->message;
        self::assertNotNull($message);
        self::assertInstanceOf(Gift::class, $message->gift);
        self::assertSame('gift-1', $message->gift->id);
        self::assertSame(100, $message->gift->upgradeStarCount);
        self::assertSame('sticker-file', $message->gift->sticker->fileId);
        self::assertSame('gift', $message->getType());
    }

    public function testBusinessConnectionFixture()
    {
        $json = file_get_contents(codecept_data_dir() . 'updates/business_connection.json');
        self::assertNotFalse($json);
        $update = new Update(Json::decode($json, true));

        self::assertSame('businessConnection', $update->getUpdateType());
        self::assertInstanceOf(BusinessConnection::class, $update->businessConnection);
        self::assertSame('conn-1', $update->businessConnection->id);
        self::assertTrue($update->businessConnection->rights->canReply);
        self::assertSame($update->businessConnection, $update->getUpdateContent());
    }

    public function testDeletedBusinessMessagesFixture()
    {
        $json = file_get_contents(codecept_data_dir() . 'updates/deleted_business_messages.json');
        self::assertNotFalse($json);
        $update = new Update(Json::decode($json, true));

        self::assertInstanceOf(BusinessMessagesDeleted::class, $update->deletedBusinessMessages);
        self::assertSame([1, 2], $update->deletedBusinessMessages->messageIds);
    }

    public function testGuestMessageFixture()
    {
        $json = file_get_contents(codecept_data_dir() . 'updates/guest_message.json');
        self::assertNotFalse($json);
        $update = new Update(Json::decode($json, true));

        self::assertInstanceOf(SentGuestMessage::class, $update->guestMessage);
        self::assertSame('inline-1', $update->guestMessage->inlineMessageId);
    }

    public function testWidgetQueryFixture()
    {
        $json = file_get_contents(codecept_data_dir() . 'updates/widget_query.json');
        self::assertNotFalse($json);
        $update = new Update(Json::decode($json, true));

        self::assertInstanceOf(WidgetQuery::class, $update->widgetQuery);
        self::assertSame('wq-1', $update->widgetQuery->id);
    }

    public function testManagedBotFixture()
    {
        $json = file_get_contents(codecept_data_dir() . 'updates/managed_bot.json');
        self::assertNotFalse($json);
        $update = new Update(Json::decode($json, true));

        self::assertInstanceOf(ManagedBotUpdated::class, $update->managedBot);
        self::assertSame('my_managed_bot', $update->managedBot->bot->username);
    }
}
