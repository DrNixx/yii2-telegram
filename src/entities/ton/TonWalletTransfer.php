<?php

namespace onix\telegram\entities\ton;

use onix\telegram\entities\Entity;

/**
 * Describes a TON wallet transfer.
 *
 * @link https://core.telegram.org/bots/api#tonwallettransfer
 *
 * @property-read string $amount Amount transferred
 * @property-read string|null $comment Optional. Comment of the transfer
 * @property-read string|null $transactionHash Optional. Hash of the transaction
 * @property-read string|null $fromAddress Optional. Sender address
 * @property-read string|null $toAddress Optional. Recipient address
 */
class TonWalletTransfer extends Entity
{
    public function attributes(): array
    {
        return ['amount', 'comment', 'transactionHash', 'fromAddress', 'toAddress'];
    }
}
