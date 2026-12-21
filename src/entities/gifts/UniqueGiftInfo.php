<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;
use onix\telegram\entities\MessageEntity;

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
 * @property-read string|null $text Optional. Text of the message to be shown with the gift
 * @property-read MessageEntity[]|null $entities Optional. Special entities that appear in the text
 * @property-read bool|null $isPrivate Optional. True, if the gift was received in a private chat
 */
class UniqueGiftInfo extends Entity
{
    public function attributes(): array
    {
        return ['gift', 'origin', 'lastResaleStarCount', 'nextTransferDate', 'ownedGiftId', 'text', 'entities', 'isPrivate'];
    }

    protected function subEntities(): array
    {
        return ['gift' => UniqueGift::class, 'entities' => [MessageEntity::class]];
    }
}
