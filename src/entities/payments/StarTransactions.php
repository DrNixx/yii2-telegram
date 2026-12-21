<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

/**
 * Contains a list of Telegram Star transactions.
 *
 * @link https://core.telegram.org/bots/api#startransactions
 *
 * @property-read StarTransaction[] $transactions The list of transactions
 */
class StarTransactions extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['transactions'];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'transactions' => [StarTransaction::class],
        ];
    }
}
