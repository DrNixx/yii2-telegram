<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\AreaPosition;
use onix\telegram\entities\Message;
use onix\telegram\entities\ReplyParameters;
use onix\telegram\entities\rich\RichTextBold;
use onix\telegram\entities\story\StoryArea;
use onix\telegram\entities\story\StoryAreaPosition;
use onix\telegram\entities\ton\TonWalletTransfer;

class BotApi10TonAndMiscTest extends Unit
{
    public function testAreaPositionAndStoryArea(): void
    {
        $area = new StoryArea([
            'position' => [
                'x_percentage' => 1,
                'y_percentage' => 2,
                'width_percentage' => 3,
                'height_percentage' => 4,
                'rotation_angle' => 0,
                'corner_radius_percentage' => 0,
            ],
            'type' => ['type' => 'link', 'url' => 'https://example.com'],
        ]);

        self::assertInstanceOf(AreaPosition::class, $area->position);
        self::assertInstanceOf(StoryAreaPosition::class, new StoryAreaPosition(['x_percentage' => 1]));
    }

    public function testMessageTonTransferAndQuoteRichTexts(): void
    {
        $message = new Message([
            'message_id' => 1,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'private'],
            'ton_wallet_transfer' => ['amount' => '1.5', 'comment' => 'thanks', 'transaction_hash' => 'abc'],
        ]);

        self::assertInstanceOf(TonWalletTransfer::class, $message->tonWalletTransfer);
        self::assertSame('1.5', $message->tonWalletTransfer->amount);

        $reply = new ReplyParameters([
            'message_id' => 1,
            'quote' => 'hello',
            'quote_rich_texts' => [['type' => 'bold', 'text' => 'hello']],
        ]);
        self::assertCount(1, $reply->quoteRichTexts);
        self::assertInstanceOf(RichTextBold::class, $reply->quoteRichTexts[0]);
    }
}
