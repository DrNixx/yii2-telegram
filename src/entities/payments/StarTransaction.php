<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

/**
 * Describes a Telegram Star transaction. Note that if the buyer enters their Telegram Stars balance
 * during a payment, the amount of the transaction will be equal to the number of Stars they paid.
 *
 * @link https://core.telegram.org/bots/api#startransaction
 *
 * @property-read string $id Unique identifier of the transaction. Coincides with the identifier of the original
 * transaction for refund transactions. Coincides with SuccessfulPayment.telegram_payment_charge_id for successful
 * incoming payments and with FailedPayment.telegram_payment_charge_id for failed incoming payments.
 * @property-read int $amount The amount of Telegram Stars that were transferred
 * @property-read int|null $nanostarAmount Optional. The number of 1/1000000000 shares of Telegram Stars that were
 * transferred; from -999999999 to 999999999
 * @property-read int $date Date the transaction was created in Unix time
 * @property-read TransactionPartner|null $source Optional. Source of the incoming transaction,
 * or the recipient for outgoing transactions
 * @property-read TransactionPartner|null $receiver Optional. Information about the receiver of the transaction
 */
class StarTransaction extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['id', 'amount', 'nanostarAmount', 'date', 'source', 'receiver'];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'source' => TransactionPartnerFactory::class,
            'receiver' => TransactionPartnerFactory::class,
        ];
    }
}
