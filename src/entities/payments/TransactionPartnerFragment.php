<?php

namespace onix\telegram\entities\payments;

/**
 * Describes a withdrawal transaction with Fragment.
 *
 * @link https://core.telegram.org/bots/api#transactionpartnerfragment
 *
 * @property-read string $type Type of the transaction partner, always "fragment"
 * @property-read RevenueWithdrawalState|null $withdrawalState Optional. State of the transaction if the transaction
 * is outgoing
 */
class TransactionPartnerFragment extends TransactionPartner
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['type', 'withdrawalState'];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'withdrawalState' => RevenueWithdrawalStateFactory::class,
        ];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'fragment';
        parent::__construct($config);
    }
}
