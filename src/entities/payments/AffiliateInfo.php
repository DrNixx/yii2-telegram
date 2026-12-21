<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Chat;
use onix\telegram\entities\Entity;
use onix\telegram\entities\User;

/**
 * Class AffiliateInfo
 *
 * Contains information about the affiliate that received a commission via this transaction.
 *
 * @link https://core.telegram.org/bots/api#affiliateinfo
 *
 * @property-read User|null $affiliateUser Optional. The bot or user that received the commission
 * @property-read Chat|null $affiliateChat Optional. The chat that received the commission
 * @property-read int $commissionPerMille The number of Telegram Stars that the affiliate receives per 1000
 * Telegram Stars paid by the buyer
 * @property-read int $amount Integer amount of Telegram Stars, rounded to 0
 * @property-read int|null $nanostarAmount Optional. The number of 1/1000000000 shares of Telegram Stars
 */
class AffiliateInfo extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return [
            'affiliateUser',
            'affiliateChat',
            'commissionPerMille',
            'amount',
            'nanostarAmount',
        ];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'affiliateUser' => User::class,
            'affiliateChat' => Chat::class,
        ];
    }
}
