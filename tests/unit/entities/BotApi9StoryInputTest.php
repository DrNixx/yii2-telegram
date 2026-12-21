<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\LocationAddress;
use onix\telegram\entities\reaction\ReactionTypeEmoji;
use onix\telegram\entities\story\InputProfilePhotoAnimated;
use onix\telegram\entities\story\InputStoryContentPhoto;
use onix\telegram\entities\story\StoryArea;
use onix\telegram\entities\story\StoryAreaTypeLink;
use onix\telegram\entities\story\StoryAreaTypeLocation;
use onix\telegram\entities\story\StoryAreaTypeSuggestedReaction;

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

    public function testStoryAreaPolymorphism(): void
    {
        $linkArea = new StoryArea([
            'position' => [
                'x_percentage' => 10,
                'y_percentage' => 20,
                'width_percentage' => 30,
                'height_percentage' => 40,
                'rotation_angle' => 0,
                'corner_radius_percentage' => 5,
            ],
            'type' => [
                'type' => 'link',
                'url' => 'https://example.com',
            ],
        ]);

        self::assertInstanceOf(StoryAreaTypeLink::class, $linkArea->type);
        /** @var StoryAreaTypeLink $link */
        $link = $linkArea->type;
        self::assertSame('https://example.com', $link->url);
        self::assertSame(10, $linkArea->position->xPercentage);

        $reactionArea = new StoryArea([
            'position' => [
                'x_percentage' => 1,
                'y_percentage' => 2,
                'width_percentage' => 3,
                'height_percentage' => 4,
                'rotation_angle' => 0,
                'corner_radius_percentage' => 0,
            ],
            'type' => [
                'type' => 'suggested_reaction',
                'reaction_type' => ['type' => 'emoji', 'emoji' => '👍'],
                'is_dark' => true,
            ],
        ]);

        self::assertInstanceOf(StoryAreaTypeSuggestedReaction::class, $reactionArea->type);
        /** @var StoryAreaTypeSuggestedReaction $reaction */
        $reaction = $reactionArea->type;
        self::assertInstanceOf(ReactionTypeEmoji::class, $reaction->reactionType);
        self::assertTrue($reaction->isDark);

        $locationArea = new StoryArea([
            'position' => [
                'x_percentage' => 1,
                'y_percentage' => 2,
                'width_percentage' => 3,
                'height_percentage' => 4,
                'rotation_angle' => 0,
                'corner_radius_percentage' => 0,
            ],
            'type' => [
                'type' => 'location',
                'latitude' => 55.75,
                'longitude' => 37.62,
                'address' => ['country_code' => 'RU', 'city' => 'Moscow'],
            ],
        ]);

        self::assertInstanceOf(StoryAreaTypeLocation::class, $locationArea->type);
        /** @var StoryAreaTypeLocation $location */
        $location = $locationArea->type;
        self::assertSame('Moscow', $location->address->city);
    }
}
