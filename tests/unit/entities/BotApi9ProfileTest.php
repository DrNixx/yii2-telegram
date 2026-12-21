<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\Audio;
use onix\telegram\entities\ChatFullInfo;
use onix\telegram\entities\gifts\UniqueGift;
use onix\telegram\entities\topics\ForumTopicCreated;
use onix\telegram\entities\User;
use onix\telegram\entities\UserProfileAudios;
use onix\telegram\entities\UserRating;
use onix\telegram\entities\Video;
use onix\telegram\entities\VideoQuality;

class BotApi9ProfileTest extends Unit
{
    public function testUserAndForumTopicFlags(): void
    {
        $user = new User([
            'id' => 1,
            'first_name' => 'John',
            'has_topics_enabled' => true,
            'allows_users_to_create_topics' => true,
            'can_manage_bots' => false,
        ]);

        self::assertTrue($user->hasTopicsEnabled);
        self::assertTrue($user->allowsUsersToCreateTopics);
        self::assertFalse($user->canManageBots);

        $topic = new ForumTopicCreated([
            'name' => 'General',
            'icon_color' => 1,
            'is_name_implicit' => true,
        ]);
        self::assertTrue($topic->isNameImplicit);
    }

    public function testChatFullInfoRatingAndUniqueGiftColors(): void
    {
        $chat = new ChatFullInfo([
            'id' => -100,
            'type' => 'channel',
            'accepted_gift_types' => [
                'unlimited_gifts' => false,
                'limited_gifts' => false,
                'unique_gifts' => true,
                'premium_subscription' => false,
            ],
            'rating' => [
                'level' => 3,
                'rating' => 1500,
                'current_level_rating' => 200,
                'next_level_rating' => 500,
            ],
            'paid_message_star_count' => 10,
            'unique_gift_colors' => [
                'model_custom_emoji_id' => 1,
                'symbol_custom_emoji_id' => 2,
                'light_theme_main_color' => 3,
                'light_theme_other_color' => 4,
                'dark_theme_main_color' => 5,
                'dark_theme_other_color' => 6,
            ],
        ]);

        self::assertInstanceOf(UserRating::class, $chat->rating);
        self::assertSame(1500, $chat->rating->rating);
        self::assertSame(10, $chat->paidMessageStarCount);
        self::assertSame(3, $chat->uniqueGiftColors->lightThemeMainColor);

        $gift = new UniqueGift([
            'gift_id' => 'g1',
            'base_name' => 'Base',
            'name' => 'Unique',
            'number' => 1,
            'model' => ['name' => 'M', 'sticker' => ['file_id' => 'f', 'file_unique_id' => 'u'], 'rarity_per_mille' => 10],
            'symbol' => ['name' => 'S', 'sticker' => ['file_id' => 'f2', 'file_unique_id' => 'u2'], 'rarity_per_mille' => 20],
            'backdrop' => ['name' => 'B', 'colors' => ['center_color' => 1, 'edge_color' => 2, 'symbol_color' => 3, 'text_color' => 4]],
            'colors' => [
                'model_custom_emoji_id' => 1,
                'symbol_custom_emoji_id' => 2,
                'light_theme_main_color' => 3,
                'light_theme_other_color' => 4,
                'dark_theme_main_color' => 5,
                'dark_theme_other_color' => 6,
            ],
            'is_burned' => true,
        ]);

        self::assertSame(10, $gift->model->rarityPerMille);
        self::assertSame(20, $gift->symbol->rarityPerMille);
        self::assertTrue($gift->isBurned);
        self::assertSame(3, $gift->colors->lightThemeMainColor);
    }

    public function testVideoQualitiesAndUserProfileAudios(): void
    {
        $video = new Video([
            'file_id' => 'v1',
            'file_unique_id' => 'vu1',
            'width' => 1280,
            'height' => 720,
            'duration' => 10,
            'qualities' => [
                ['codec' => 'h264', 'width' => 1280, 'height' => 720, 'bitrate' => 1500000],
            ],
        ]);

        self::assertCount(1, $video->qualities);
        self::assertInstanceOf(VideoQuality::class, $video->qualities[0]);
        self::assertSame('h264', $video->qualities[0]->codec);

        $audios = new UserProfileAudios([
            'total_count' => 1,
            'audios' => [
                ['file_id' => 'a1', 'file_unique_id' => 'au1', 'duration' => 15],
            ],
        ]);

        self::assertSame(1, $audios->totalCount);
        self::assertInstanceOf(Audio::class, $audios->audios[0]);
    }
}
