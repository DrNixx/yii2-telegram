<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\User;
use onix\telegram\entities\gifts\Gift;

/**
 * Describes a transaction with a user.
 *
 * @link https://core.telegram.org/bots/api#transactionpartneruser
 *
 * @property-read string $type Type of the transaction partner, always "user"
 * @property-read string|null $transactionType Optional. Type of the transaction, can be "regular", "subscription",
 * "invoice_payment", "paid_media_payment", "gift_purchase", "premium_purchase", "business_account_transfer"
 * @property-read User $user Information about the user
 * @property-read AffiliateInfo|null $affiliate Optional. Information about the affiliate that received a commission
 * via this transaction
 * @property-read string|null $invoicePayload Optional. Bot-specified invoice payload
 * @property-read PaidMedia|null $paidMedia Optional. Information about the paid media bought by the user
 * @property-read string|null $paidMediaPayload Optional. Bot-specified paid media payload
 * @property-read int|null $subscriptionPeriod Optional. The duration of the paid subscription
 * @property-read Gift|null $gift Optional. Information about the gift
 */
class TransactionPartnerUser extends TransactionPartner
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return [
            'type',
            'transactionType',
            'user',
            'affiliate',
            'invoicePayload',
            'paidMedia',
            'paidMediaPayload',
            'subscriptionPeriod',
            'gift',
        ];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'user' => User::class,
            'affiliate' => AffiliateInfo::class,
            'paidMedia' => PaidMediaFactory::class,
            'gift' => Gift::class,
        ];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'user';
        parent::__construct($config);
    }
}
