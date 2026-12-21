<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

class RevenueWithdrawalStateFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'pending' => RevenueWithdrawalStatePending::class,
            'succeeded' => RevenueWithdrawalStateSucceeded::class,
            'failed' => RevenueWithdrawalStateFailed::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends RevenueWithdrawalState {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
