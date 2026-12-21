<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;
use onix\telegram\entities\MessageEntity;

/**
 * Describes a service message about a change in the list of available gifts.
 *
 * @link https://core.telegram.org/bots/api#giftinfo
 *
 * @property-read Gift $gift Information about the gift
 * @property-read string|null $ownedGiftId Optional. Unique identifier of the received gift for the bot
 * @property-read int|null $convertStarCount Optional. Number of Telegram Stars that can be claimed by the receiver
 * by converting the gift
 * @property-read int|null $prepaidUpgradeStarCount Optional. Number of Telegram Stars that were prepaid for the
 * gift to be upgraded
 * @property-read bool|null $isUpgradeSeparate Optional. True, if the gift's upgrade was purchased after the gift
 * was purchased
 * @property-read bool|null $canBeUpgraded Optional. True, if the gift can be upgraded to a unique gift
 * @property-read string|null $text Optional. Text of the message to be shown above the gift
 * @property-read MessageEntity[]|null $entities Optional. Special entities that appear in the text
 * @property-read bool|null $isPrivate Optional. True, if the gift was received in a private chat
 */
class GiftInfo extends Entity
{
    public function attributes(): array
    {
        return [
            'gift',
            'ownedGiftId',
            'convertStarCount',
            'prepaidUpgradeStarCount',
            'isUpgradeSeparate',
            'canBeUpgraded',
            'text',
            'entities',
            'isPrivate',
        ];
    }

    protected function subEntities(): array
    {
        return [
            'gift' => Gift::class,
            'entities' => [MessageEntity::class],
        ];
    }
}
