<?php

namespace onix\telegram\entities\story;

use onix\telegram\entities\Entity;

/**
 * This object describes the type of a story area. Currently, it can be one of:
 * - {@see StoryAreaTypeLocation StoryAreaTypeLocation}
 * - {@see StoryAreaTypeSuggestedReaction StoryAreaTypeSuggestedReaction}
 * - {@see StoryAreaTypeLink StoryAreaTypeLink}
 * - {@see StoryAreaTypeWeather StoryAreaTypeWeather}
 * - {@see StoryAreaTypeUniqueGift StoryAreaTypeUniqueGift}
 *
 * @link https://core.telegram.org/bots/api#storyareatype
 *
 * @property-read string $type Type of the area
 */
abstract class StoryAreaType extends Entity
{
}
