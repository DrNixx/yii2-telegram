<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\business\BusinessConnection;
use onix\telegram\entities\business\BusinessMessagesDeleted;
use onix\telegram\entities\ChatFullInfo;
use onix\telegram\entities\Message;
use onix\telegram\entities\ServerResponse;
use onix\telegram\entities\User;
use onix\telegram\Telegram;
use Yii;
use yii\helpers\Json;

class BotApi9BusinessTest extends Unit
{
    private function setRequestAction(string $action): void
    {
        /** @var Telegram $telegram */
        $telegram = Yii::$app->get('telegram');
        $request = $telegram->request;
        $change = function () use ($action) {
            /** @noinspection PhpUndefinedFieldInspection */
            $this->_current_action = $action;
        };
        $change->bindTo($request, get_class($request))();
    }

    public function testBusinessConnectionWithRights(): void
    {
        $connection = new BusinessConnection([
            'id' => 'conn-1',
            'user' => ['id' => 42, 'first_name' => 'Owner'],
            'user_chat_id' => 42,
            'date' => 1700000000,
            'rights' => ['can_reply' => true, 'can_manage_stories' => true],
            'is_enabled' => true,
        ]);

        self::assertInstanceOf(User::class, $connection->user);
        self::assertTrue($connection->rights->canReply);
        self::assertTrue($connection->rights->canManageStories);
        self::assertTrue($connection->isEnabled);
    }

    public function testBusinessMessagesDeleted(): void
    {
        $deleted = new BusinessMessagesDeleted([
            'business_connection_id' => 'conn-1',
            'chat' => ['id' => 42, 'type' => 'private'],
            'message_ids' => [1, 2, 3],
        ]);

        self::assertSame([1, 2, 3], $deleted->messageIds);
        self::assertSame(42, $deleted->chat->id);
    }

    public function testGetChatReturnsChatFullInfo(): void
    {
        $this->setRequestAction('getChat');

        $payload = '{
            "ok": true,
            "result": {
                "id": 42,
                "type": "private",
                "accent_color_id": 1,
                "max_reaction_count": 3,
                "accepted_gift_types": {
                    "unlimited_gifts": true,
                    "limited_gifts": false,
                    "unique_gifts": true,
                    "premium_subscription": false
                }
            }
        }';

        $server = new ServerResponse(Json::decode($payload, true));
        self::assertInstanceOf(ChatFullInfo::class, $server->result);
        /** @var ChatFullInfo $chat */
        $chat = $server->result;
        self::assertSame(42, $chat->id);
        self::assertTrue($chat->acceptedGiftTypes->unlimitedGifts);
        self::assertFalse($chat->acceptedGiftTypes->limitedGifts);
    }

    public function testMessageUniqueGiftAndPaidMessageFields(): void
    {
        $message = new Message([
            'message_id' => 1,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'private'],
            'unique_gift' => [
                'gift_id' => 'gift-1',
                'base_name' => 'Base',
                'name' => 'Unique',
                'number' => 7,
                'model' => ['name' => 'M', 'sticker' => ['file_id' => 'f', 'file_unique_id' => 'u']],
                'symbol' => ['name' => 'S', 'sticker' => ['file_id' => 'f2', 'file_unique_id' => 'u2']],
                'backdrop' => [
                    'name' => 'B',
                    'colors' => ['center_color' => 1, 'edge_color' => 2, 'symbol_color' => 3, 'text_color' => 4],
                ],
            ],
            'paid_message_star_count' => 10,
            'paid_message_price_changed' => ['paid_message_star_count' => 10],
        ]);

        self::assertSame('unique_gift', $message->getType());
        self::assertSame('Unique', $message->uniqueGift->name);
        self::assertSame(10, $message->paidMessageStarCount);
        self::assertSame(10, $message->paidMessagePriceChanged->paidMessageStarCount);
    }

    public function testGetBusinessConnectionResponse(): void
    {
        $this->setRequestAction('getBusinessConnection');

        $payload = '{
            "ok": true,
            "result": {
                "id": "conn-1",
                "user": {"id": 42, "first_name": "Owner"},
                "user_chat_id": 42,
                "date": 1700000000,
                "rights": {"can_reply": true},
                "is_enabled": true
            }
        }';

        $server = new ServerResponse(Json::decode($payload, true));
        self::assertInstanceOf(BusinessConnection::class, $server->result);
        /** @var BusinessConnection $connection */
        $connection = $server->result;
        self::assertSame('conn-1', $connection->id);
    }
}
