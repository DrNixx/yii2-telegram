<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\InlineKeyboardButton;
use onix\telegram\entities\MessageGenerationStopped;
use onix\telegram\entities\rich\InputRichBlockButtons;
use onix\telegram\entities\rich\RichBlockButtons;
use onix\telegram\entities\rich\RichMessageButton;
use onix\telegram\entities\Update;

class BotApi10RichButtonsTest extends Unit
{
    public function testRichButtons(): void
    {
        $button = new RichMessageButton([
            'text' => 'Open',
            'url' => 'https://example.com',
            'style' => 'primary',
            'icon_custom_emoji_id' => '123',
        ]);
        self::assertSame('primary', $button->style);
        self::assertSame('https://example.com', $button->url);

        $buttonsBlock = new RichBlockButtons([
            'buttons' => [[['text' => 'A', 'url' => 'https://a.example']]],
        ]);
        self::assertSame('buttons', $buttonsBlock->type);
        self::assertCount(1, $buttonsBlock->buttons);

        $inputButtons = new InputRichBlockButtons(['buttons' => []]);
        self::assertSame('buttons', $inputButtons->type);
    }

    public function testDisabledButtonAndGenerationStopped(): void
    {
        $inline = new InlineKeyboardButton(['text' => 'No', 'disabled' => true]);
        self::assertTrue($inline->disabled);

        $update = new Update([
            'update_id' => 1,
            'stopped_message_generation' => [
                'chat' => ['id' => 1, 'type' => 'private'],
                'message_id' => 5,
            ],
        ]);
        self::assertInstanceOf(MessageGenerationStopped::class, $update->stoppedMessageGeneration);
        self::assertSame(5, $update->stoppedMessageGeneration->messageId);
    }
}
