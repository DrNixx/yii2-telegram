<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\Message;
use onix\telegram\entities\rich\RichBlockExpandableBlockQuotation;
use onix\telegram\entities\rich\RichBlockFactory;
use onix\telegram\entities\rich\RichBlockParagraph;
use onix\telegram\entities\rich\RichBlockTable;
use onix\telegram\entities\rich\RichTextBold;

class BotApi10RichBlockTest extends Unit
{
    public function testRichBlockFactory(): void
    {
        $paragraph = RichBlockFactory::make([
            'type' => 'paragraph',
            'text' => ['type' => 'bold', 'text' => 'Title'],
        ], 'bot');

        self::assertInstanceOf(RichBlockParagraph::class, $paragraph);
        self::assertInstanceOf(RichTextBold::class, $paragraph->text);
        self::assertSame('Title', $paragraph->text->text);

        $quote = RichBlockFactory::make([
            'type' => 'expandable_block_quotation',
            'is_expanded' => true,
            'blocks' => [
                ['type' => 'paragraph', 'text' => ['type' => 'plain', 'text' => 'Inner']],
            ],
        ], 'bot');

        self::assertInstanceOf(RichBlockExpandableBlockQuotation::class, $quote);
        self::assertTrue($quote->isExpanded);
        self::assertCount(1, $quote->blocks);
        self::assertInstanceOf(RichBlockParagraph::class, $quote->blocks[0]);

        $table = new RichBlockTable([
            'rows' => [['cells' => [['text' => 'A']]]],
            'is_compact' => true,
        ]);
        self::assertTrue($table->isCompact);
        self::assertCount(1, $table->rows);

        $message = new Message([
            'message_id' => 1,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'private'],
            'rich_message' => ['blocks' => [['type' => 'paragraph', 'text' => ['type' => 'plain', 'text' => 'Hi']]]],
        ]);

        self::assertSame('rich_message', $message->getType());
        self::assertSame('Hi', $message->richMessage->blocks[0]['text']['text']);
    }
}
