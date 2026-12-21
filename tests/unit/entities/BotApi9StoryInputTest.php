<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\LocationAddress;
use onix\telegram\entities\story\InputProfilePhotoAnimated;
use onix\telegram\entities\story\InputStoryContentPhoto;

class BotApi9StoryInputTest extends Unit
{
    public function testStoryInputEntities(): void
    {
        $photo = new InputProfilePhotoAnimated([
            'animation' => 'attach://anim',
            'main_frame_timestamp' => 1.5,
        ]);
        self::assertSame('animated', $photo->type);
        self::assertSame(1.5, $photo->mainFrameTimestamp);

        $content = new InputStoryContentPhoto(['photo' => 'attach://photo']);
        self::assertSame('photo', $content->type);
        self::assertSame('attach://photo', $content->photo);

        $address = new LocationAddress([
            'country_code' => 'US',
            'state' => 'CA',
            'city' => 'San Francisco',
            'street_address' => '1 Market St',
        ]);
        self::assertSame('US', $address->countryCode);
        self::assertSame('1 Market St', $address->streetAddress);
    }
}
