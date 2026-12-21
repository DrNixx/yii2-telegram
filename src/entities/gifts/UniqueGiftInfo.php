<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;

/**
 * Describes a service message about a change in the list of available gifts.
 *
 * @link https://core.telegram.org/bots/api#uniquegiftinfo
 *
 * @property-read UniqueGift $gift Information about the gift
 * @property-read string $origin Origin of the gift, can be "upgrade", "resale", "gift", "transfer"
 * @property-read int|null $lastResaleStarCount Optional. The number of Telegram Stars that were paid for the last
 * resale of the gift
 * @property-read int|null $nextTransferDate Optional. Date when the gift can be transferred to another owner
 * @property-read string|null $ownedGiftId Optional. Unique identifier of the received gift for the bot
 */
class UniqueGiftInfo extends Entity
{
    public function attributes(): array
    {
        return ['gift', 'origin', 'lastResaleStarCount', 'nextTransferDate', 'ownedGiftId'];
    }

    protected function subEntities(): array
    {
        return ['gift' => UniqueGift::class];
    }
}
