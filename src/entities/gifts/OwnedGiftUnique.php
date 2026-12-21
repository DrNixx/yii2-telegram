<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\User;

/**
 * Describes a unique gift received and owned by a user or a chat.
 *
 * @link https://core.telegram.org/bots/api#ownedgiftunique
 *
 * @property-read string $type Type of the gift, always "unique"
 * @property-read UniqueGift $gift Information about the unique gift
 * @property-read string|null $ownedGiftId Optional. Unique identifier of the gift for the bot
 * @property-read User|null $senderUser Optional. Sender of the gift if it is a known user
 * @property-read int $sendDate Date the gift was sent in Unix time
 * @property-read bool|null $isSaved Optional. True, if the gift is displayed on the account's profile page
 * @property-read bool|null $canBeTransferred Optional. True, if the gift can be transferred to another owner
 * @property-read int|null $transferStarCount Optional. Number of Telegram Stars that must be paid for transfer
 * @property-read int|null $nextTransferDate Optional. Date when the gift can be transferred to another owner
 */
class OwnedGiftUnique extends OwnedGift
{
    public function attributes(): array
    {
        return [
            'type',
            'gift',
            'ownedGiftId',
            'senderUser',
            'sendDate',
            'isSaved',
            'canBeTransferred',
            'transferStarCount',
            'nextTransferDate',
        ];
    }

    protected function subEntities(): array
    {
        return [
            'gift' => UniqueGift::class,
            'senderUser' => User::class,
        ];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'unique';
        parent::__construct($config);
    }
}
