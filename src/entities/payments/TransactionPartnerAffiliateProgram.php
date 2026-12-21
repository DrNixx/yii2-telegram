<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\User;

/**
 * Describes the affiliate program that issued the affiliate commission received via this transaction.
 *
 * @link https://core.telegram.org/bots/api#transactionpartneraffiliateprogram
 *
 * @property-read string $type Type of the transaction partner, always "affiliate_program"
 * @property-read User|null $sponsorUser Optional. Information about the bot that sponsored the affiliate program
 * @property-read int $commissionPerMille The number of Telegram Stars received by the bot for each 1000
 * Telegram Stars paid through the affiliate program
 */
class TransactionPartnerAffiliateProgram extends TransactionPartner
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['type', 'sponsorUser', 'commissionPerMille'];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'sponsorUser' => User::class,
        ];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'affiliate_program';
        parent::__construct($config);
    }
}
