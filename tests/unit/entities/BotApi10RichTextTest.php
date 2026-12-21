<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\rich\InputMessageContentBlocks;
use onix\telegram\entities\rich\InputMessageContentFactory;
use onix\telegram\entities\rich\InputRichMessage;
use onix\telegram\entities\rich\RichTextBold;
use onix\telegram\entities\rich\RichTextFactory;
use onix\telegram\entities\rich\RichTextSequence;
use onix\telegram\entities\rich\RichTextTonAddress;
use onix\telegram\entities\rich\RichTextUrl;

class BotApi10RichTextTest extends Unit
{
    public function testRichTextFactory(): void
    {
        $bold = RichTextFactory::make(['type' => 'bold', 'text' => 'Hello'], 'bot');
        self::assertInstanceOf(RichTextBold::class, $bold);
        self::assertSame('bold', $bold->type);
        self::assertSame('Hello', $bold->text);

        $url = RichTextFactory::make(['type' => 'url', 'text' => 'site', 'url' => 'https://example.com'], 'bot');
        self::assertInstanceOf(RichTextUrl::class, $url);
        self::assertSame('https://example.com', $url->url);

        $ton = RichTextFactory::make(['type' => 'ton_address', 'wallet_address' => 'EQ...'], 'bot');
        self::assertInstanceOf(RichTextTonAddress::class, $ton);
        self::assertSame('EQ...', $ton->walletAddress);

        $seq = new RichTextSequence([
            'items' => [
                ['type' => 'bold', 'text' => 'A'],
                ['type' => 'url', 'text' => 'B', 'url' => 'https://b.example'],
            ],
        ]);
        self::assertCount(2, $seq->items);
        self::assertInstanceOf(RichTextBold::class, $seq->items[0]);
        self::assertInstanceOf(RichTextUrl::class, $seq->items[1]);
    }

    public function testInputRichMessage(): void
    {
        $message = new InputRichMessage([
            'content' => [
                'type' => 'blocks',
                'blocks' => [['type' => 'paragraph', 'text' => 'Hi']],
            ],
            'blocks' => [['type' => 'paragraph']],
        ]);

        self::assertInstanceOf(InputMessageContentBlocks::class, $message->content);
        self::assertCount(1, $message->blocks);

        $text = InputMessageContentFactory::make(['type' => 'text', 'text' => 'Hello'], 'bot');
        self::assertSame('Hello', $text->text);
    }
}
