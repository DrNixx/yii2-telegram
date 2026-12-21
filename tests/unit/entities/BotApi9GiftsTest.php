<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\gifts\AcceptedGiftTypes;
use onix\telegram\entities\gifts\GiftInfo;
use onix\telegram\entities\gifts\UniqueGift;
use onix\telegram\entities\gifts\UniqueGiftInfo;
use onix\telegram\entities\gifts\UniqueGiftModel;

class BotApi9GiftsTest extends Unit
{
    public function testUniqueGiftParsing(): void
    {
        $uniqueGift = new UniqueGift([
            'gift_id' => 'gift-1',
            'base_name' => 'Base gift',
            'name' => 'Unique gift #5',
            'number' => 5,
            'model' => [
                'name' => 'Model',
                'sticker' => [
                    'file_id' => 'model-sticker',
                    'file_unique_id' => 'model-sticker-u',
                    'type' => 'regular',
                    'width' => 512,
                    'height' => 512,
                    'is_animated' => false,
                    'is_video' => false,
                ],
            ],
            'symbol' => [
                'name' => 'Symbol',
                'sticker' => [
                    'file_id' => 'symbol-sticker',
                    'file_unique_id' => 'symbol-sticker-u',
                    'type' => 'regular',
                    'width' => 512,
                    'height' => 512,
                    'is_animated' => false,
                    'is_video' => false,
                ],
            ],
            'backdrop' => [
                'name' => 'Backdrop',
                'rarity_per_mille' => 100,
                'colors' => [
                    'center_color' => 1,
                    'edge_color' => 2,
                    'symbol_color' => 3,
                    'text_color' => 4,
                ],
            ],
        ]);

        self::assertInstanceOf(UniqueGiftModel::class, $uniqueGift->model);
        self::assertSame('Model', $uniqueGift->model->name);
        self::assertSame('model-sticker', $uniqueGift->model->sticker->fileId);
        self::assertSame(100, $uniqueGift->backdrop->rarityPerMille);
        self::assertSame(1, $uniqueGift->backdrop->colors->centerColor);
    }

    public function testGiftInfoAndAcceptedGiftTypes(): void
    {
        $accepted = new AcceptedGiftTypes([
            'unlimited_gifts' => true,
            'limited_gifts' => true,
            'unique_gifts' => false,
            'premium_subscription' => true,
        ]);

        self::assertTrue($accepted->unlimitedGifts);
        self::assertFalse($accepted->uniqueGifts);

        $info = new GiftInfo([
            'gift' => [
                'id' => 'gift-1',
                'star_count' => 50,
                'sticker' => [
                    'file_id' => 'sticker-file',
                    'file_unique_id' => 'sticker-unique',
                ],
            ],
            'owned_gift_id' => 'owned-1',
            'convert_star_count' => 40,
            'can_be_upgraded' => true,
        ]);

        self::assertSame('gift-1', $info->gift->id);
        self::assertSame('owned-1', $info->ownedGiftId);
        self::assertTrue($info->canBeUpgraded);

        $uniqueInfo = new UniqueGiftInfo([
            'gift' => [
                'gift_id' => 'gift-1',
                'base_name' => 'Base',
                'name' => 'Unique',
                'number' => 1,
                'model' => ['name' => 'M', 'sticker' => ['file_id' => 'f', 'file_unique_id' => 'u']],
                'symbol' => ['name' => 'S', 'sticker' => ['file_id' => 'f2', 'file_unique_id' => 'u2']],
                'backdrop' => ['name' => 'B', 'colors' => ['center_color' => 1, 'edge_color' => 2, 'symbol_color' => 3, 'text_color' => 4]],
            ],
            'origin' => 'upgrade',
        ]);

        self::assertSame('upgrade', $uniqueInfo->origin);
        self::assertInstanceOf(UniqueGift::class, $uniqueInfo->gift);
    }
}
