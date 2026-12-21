<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\MessageEntity;
use onix\telegram\entities\User;

/**
 * Describes a regular gift owned by a user or a chat.
 *
 * @link https://core.telegram.org/bots/api#ownedgiftregular
 *
 * @property-read string $type Type of the gift, always "regular"
 * @property-read Gift $gift Information about the regular gift
 * @property-read string|null $ownedGiftId Optional. Unique identifier of the gift for the bot
 * @property-read User|null $senderUser Optional. Sender of the gift if it is a known user
 * @property-read int $sendDate Date the gift was sent in Unix time
 * @property-read string|null $text Optional. Text of the message that was added to the gift
 * @property-read MessageEntity[]|null $entities Optional. Special entities that appear in the text
 * @property-read bool|null $isPrivate Optional. True, if the gift was received in a private chat
 * @property-read bool|null $isSaved Optional. True, if the gift is displayed on the account's profile page
 * @property-read bool|null $canBeUpgraded Optional. True, if the gift can be upgraded to a unique gift
 * @property-read bool|null $wasRefunded Optional. True, if the gift was refunded and isn't available anymore
 * @property-read int|null $convertStarCount Optional. Number of Telegram Stars that can be claimed by the receiver
 * by converting the gift
 * @property-read int|null $prepaidUpgradeStarCount Optional. Number of Telegram Stars that were prepaid for the
 * gift to be upgraded
 * @property-read bool|null $isUpgradeSeparate Optional. True, if the gift's upgrade was purchased after the gift
 * was purchased
 * @property-read int|null $uniqueGiftNumber Optional. Unique number of the gift
 */
class OwnedGiftRegular extends OwnedGift
{
    public function attributes(): array
    {
        return [
            'type',
            'gift',
            'ownedGiftId',
            'senderUser',
            'sendDate',
            'text',
            'entities',
            'isPrivate',
            'isSaved',
            'canBeUpgraded',
            'wasRefunded',
            'convertStarCount',
            'prepaidUpgradeStarCount',
            'isUpgradeSeparate',
            'uniqueGiftNumber',
        ];
    }

    protected function subEntities(): array
    {
        return [
            'gift' => Gift::class,
            'senderUser' => User::class,
            'entities' => [MessageEntity::class],
        ];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'regular';
        parent::__construct($config);
    }
}
