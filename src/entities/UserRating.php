<?php

namespace onix\telegram\entities;

/**
 * Represents a rating in a chat.
 *
 * @link https://core.telegram.org/bots/api#userrating
 *
 * @property-read int $level The user's level
 * @property-read int $rating The user's rating
 * @property-read int|null $currentLevelRating Optional. The number of Telegram Stars that the user needs to
 * reach the next level
 * @property-read int|null $nextLevelRating Optional. The number of Telegram Stars required to reach the next level
 */
class UserRating extends Entity
{
    public function attributes(): array
    {
        return ['level', 'rating', 'currentLevelRating', 'nextLevelRating'];
    }
}
