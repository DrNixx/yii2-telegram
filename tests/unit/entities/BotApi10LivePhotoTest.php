<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\inputMedia\InputPaidMediaLivePhoto;
use onix\telegram\entities\LivePhoto;
use onix\telegram\entities\Message;
use onix\telegram\entities\payments\PaidMediaInfo;
use onix\telegram\entities\payments\PaidMediaLivePhoto;

class BotApi10LivePhotoTest extends Unit
{
    public function testLivePhotoFields(): void
    {
        $message = new Message([
            'message_id' => 1,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'private'],
            'live_photo' => [
                'photo' => [['file_id' => 'p1', 'file_unique_id' => 'pu1', 'width' => 10, 'height' => 10]],
                'video' => ['file_id' => 'v1', 'file_unique_id' => 'vu1', 'width' => 10, 'height' => 10, 'duration' => 3],
            ],
        ]);

        self::assertInstanceOf(LivePhoto::class, $message->livePhoto);
        self::assertCount(1, $message->livePhoto->photo);
        self::assertSame('v1', $message->livePhoto->video->fileId);
    }

    public function testPaidMediaLivePhoto(): void
    {
        $info = new PaidMediaInfo([
            'star_count' => 5,
            'paid_media' => [
                [
                    'type' => 'live_photo',
                    'photo' => [
                        'photo' => [['file_id' => 'p1', 'file_unique_id' => 'pu1', 'width' => 10, 'height' => 10]],
                        'video' => ['file_id' => 'v1', 'file_unique_id' => 'vu1', 'width' => 10, 'height' => 10, 'duration' => 3],
                    ],
                ],
            ],
        ]);

        self::assertInstanceOf(PaidMediaLivePhoto::class, $info->paidMedia[0]);

        $input = new InputPaidMediaLivePhoto(['media' => 'attach://lp', 'photo' => 'attach://p']);
        self::assertSame('live_photo', $input->type);
        self::assertSame('attach://p', $input->photo);
    }
}
