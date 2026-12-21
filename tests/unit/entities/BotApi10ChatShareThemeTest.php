<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\chatShareTheme\ChatShareTheme;
use onix\telegram\entities\chatShareTheme\EmojiTypeEmoji;

class BotApi10ChatShareThemeTest extends Unit
{
    public function testChatShareThemeParsing(): void
    {
        $theme = new ChatShareTheme([
            'id' => 't-1',
            'title' => 'Theme',
            'emoji' => ['type' => 'emoji', 'emoji' => '🎉'],
            'backdrop' => [
                'name' => 'Backdrop',
                'rarity_per_mille' => 50,
                'colors' => [
                    'center_color' => 1,
                    'edge_color' => 2,
                    'symbol_color' => 3,
                    'text_color' => 4,
                ],
            ],
        ]);

        self::assertInstanceOf(EmojiTypeEmoji::class, $theme->emoji);
        self::assertSame('🎉', $theme->emoji->emoji);
        self::assertSame(50, $theme->backdrop->rarityPerMille);
        self::assertSame(1, $theme->backdrop->colors->centerColor);
    }
}
