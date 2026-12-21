<?php

namespace onix\telegram\entities\payments;

/**
 * The withdrawal failed and the transaction was refunded.
 *
 * @link https://core.telegram.org/bots/api#revenuewithdrawalstatefailed
 *
 * @property-read string $type Type of the state, always "failed"
 */
class RevenueWithdrawalStateFailed extends RevenueWithdrawalState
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
        $config['type'] = 'failed';
        parent::__construct($config);
    }
}
