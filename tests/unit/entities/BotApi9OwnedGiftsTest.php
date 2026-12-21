<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\gifts\OwnedGiftRegular;
use onix\telegram\entities\gifts\OwnedGifts;
use onix\telegram\entities\gifts\OwnedGiftUnique;
use onix\telegram\entities\ServerResponse;
use onix\telegram\Telegram;
use Yii;
use yii\helpers\Json;

class BotApi9OwnedGiftsTest extends Unit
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

    public function testOwnedGiftsPolymorphism(): void
    {
        $owned = new OwnedGifts([
            'total_count' => 2,
            'gifts' => [
                [
                    'type' => 'regular',
                    'send_date' => 1700000000,
                    'gift' => ['id' => 'gift-1', 'star_count' => 50, 'sticker' => ['file_id' => 'f', 'file_unique_id' => 'u']],
                    'sender_user' => ['id' => 42, 'first_name' => 'John'],
                    'is_saved' => true,
                    'can_be_upgraded' => true,
                ],
                [
                    'type' => 'unique',
                    'send_date' => 1700000001,
                    'gift' => [
                        'gift_id' => 'gift-1',
                        'base_name' => 'Base',
                        'name' => 'Unique',
                        'number' => 1,
                        'model' => ['name' => 'M', 'sticker' => ['file_id' => 'f', 'file_unique_id' => 'u']],
                        'symbol' => ['name' => 'S', 'sticker' => ['file_id' => 'f2', 'file_unique_id' => 'u2']],
                        'backdrop' => ['name' => 'B', 'colors' => ['center_color' => 1, 'edge_color' => 2, 'symbol_color' => 3, 'text_color' => 4]],
                    ],
                    'is_saved' => true,
                    'can_be_transferred' => true,
                    'transfer_star_count' => 25,
                ],
            ],
        ]);

        self::assertSame(2, $owned->totalCount);
        self::assertCount(2, $owned->gifts);
        self::assertInstanceOf(OwnedGiftRegular::class, $owned->gifts[0]);
        self::assertInstanceOf(OwnedGiftUnique::class, $owned->gifts[1]);
        /** @var OwnedGiftRegular $regular */
        $regular = $owned->gifts[0];
        self::assertSame(42, $regular->senderUser->id);
        /** @var OwnedGiftUnique $unique */
        $unique = $owned->gifts[1];
        self::assertSame(25, $unique->transferStarCount);
        self::assertSame('Unique', $unique->gift->name);
    }

    public function testGetUserGiftsResponse(): void
    {
        $this->setRequestAction('getUserGifts');

        $payload = '{"ok": true, "result": {"total_count": 1, "gifts": [
            {"type": "regular", "send_date": 1700000000, "gift": {"id": "g1", "star_count": 1,
            "sticker": {"file_id": "f", "file_unique_id": "u"}}}
        ]}}';

        $server = new ServerResponse(Json::decode($payload, true));
        self::assertInstanceOf(OwnedGifts::class, $server->result);
        /** @var OwnedGifts $result */
        $result = $server->result;
        self::assertSame(1, $result->totalCount);
    }
}
