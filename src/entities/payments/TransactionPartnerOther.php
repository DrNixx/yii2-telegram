<?php

namespace onix\telegram\entities\payments;

/**
 * Describes a transaction with an unknown partner.
 *
 * @link https://core.telegram.org/bots/api#transactionpartnerother
 *
 * @property-read string $type Type of the transaction partner, always "other"
 */
class TransactionPartnerOther extends TransactionPartner
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['type'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'other';
        parent::__construct($config);
    }
}
