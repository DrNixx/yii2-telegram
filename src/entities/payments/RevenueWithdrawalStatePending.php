<?php

namespace onix\telegram\entities\payments;

/**
 * The withdrawal is in progress.
 *
 * @link https://core.telegram.org/bots/api#revenuewithdrawalstatepending
 *
 * @property-read string $type Type of the state, always "pending"
 */
class RevenueWithdrawalStatePending extends RevenueWithdrawalState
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
        $config['type'] = 'pending';
        parent::__construct($config);
    }
}
