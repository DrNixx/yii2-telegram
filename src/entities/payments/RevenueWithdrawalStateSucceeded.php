<?php

namespace onix\telegram\entities\payments;

/**
 * The withdrawal succeeded.
 *
 * @link https://core.telegram.org/bots/api#revenuewithdrawalstatesucceeded
 *
 * @property-read string $type Type of the state, always "succeeded"
 * @property-read int $date Date the withdrawal was completed in Unix time
 * @property-read string $url An HTTPS URL that can be used to see transaction details
 */
class RevenueWithdrawalStateSucceeded extends RevenueWithdrawalState
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['type', 'date', 'url'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'succeeded';
        parent::__construct($config);
    }
}
