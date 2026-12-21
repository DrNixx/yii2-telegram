<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\inputMedia\InputMediaSticker;
use onix\telegram\entities\poll\InputPollMedia;
use onix\telegram\entities\poll\PollMedia;
use onix\telegram\entities\Poll;
use onix\telegram\entities\PollOption;

class BotApi10PollMediaTest extends Unit
{
    public function testPollMediaFields(): void
    {
        $poll = new Poll([
            'id' => 'p1',
            'question' => 'Q?',
            'question_media' => [
                'type' => 'link',
                'link' => ['url' => 'https://example.com'],
            ],
            'options' => [
                ['text' => 'A', 'voter_count' => 1, 'media' => ['type' => 'link', 'link' => ['url' => 'https://a.example']]],
                ['text' => 'B', 'voter_count' => 2],
            ],
            'total_voter_count' => 3,
            'is_closed' => false,
            'is_anonymous' => true,
            'type' => 'regular',
            'allows_multiple_answers' => false,
        ]);

        self::assertInstanceOf(PollMedia::class, $poll->questionMedia);
        self::assertSame('https://example.com', $poll->questionMedia->link->url);
        self::assertInstanceOf(PollOption::class, $poll->options[0]);
        self::assertInstanceOf(PollMedia::class, $poll->options[0]->media);
        self::assertSame('https://a.example', $poll->options[0]->media->link->url);

        $input = new InputPollMedia(['type' => 'link', 'link' => ['url' => 'https://x.example']]);
        self::assertSame('https://x.example', $input->link->url);

        $sticker = new InputMediaSticker(['media' => 'file-id', 'emoji' => '😀']);
        self::assertSame('sticker', $sticker->type);
        self::assertSame('😀', $sticker->emoji);
    }
}
