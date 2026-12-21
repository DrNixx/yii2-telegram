<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Chat;
use onix\telegram\entities\Entity;
use onix\telegram\entities\Sticker;

/**
 * Class Gift
 *
 * This object represents a gift that can be sent by the bot.
 *
 * @link https://core.telegram.org/bots/api#gift
 *
 * @property-read string $id Unique identifier of the gift
 * @property-read Sticker $sticker The sticker that represents the gift
 * @property-read int $starCount The number of Telegram Stars that must be paid to send the sticker
 * @property-read int $upgradeStarCount Optional. The number of Telegram Stars that must be paid to upgrade the gift
 * to a unique one
 * @property-read bool $isPremium Optional. True, if the gift can only be purchased by Telegram Premium subscribers
 * @property-read bool $hasColors Optional. True, if the gift can be upgraded to a unique gift
 * @property-read int $totalCount Optional. The total number of gifts that can be sent
 * @property-read int $remainingCount Optional. The number of remaining gifts that can be sent
 * @property-read Chat|null $publisherChat Optional. The chat that published the gift
 */
class Gift extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return [
            'id',
            'sticker',
            'starCount',
            'upgradeStarCount',
            'isPremium',
            'hasColors',
            'totalCount',
            'remainingCount',
            'publisherChat',
        ];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'sticker' => Sticker::class,
            'publisherChat' => Chat::class,
        ];
    }
}
