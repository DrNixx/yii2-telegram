<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

/**
 * Class SuccessfulPayment
 *
 * This object contains basic information about a successful payment.
 *
 * @link https://core.telegram.org/bots/api#successfulpayment
 *
 * @property-read string $currency Three-letter ISO 4217 currency code
 * @property-read int $totalAmount Total price in the smallest units of the currency (integer, not float/double).
 * @property-read string $invoicePayload Bot specified invoice payload
 * @property-read string $shippingOptionId Optional. Identifier of the shipping option chosen by the user
 * @property-read OrderInfo $orderInfo Optional. Order info provided by the user
 * @property-read int $subscriptionExpirationDate Optional. Expiration date of the subscription, in Unix time;
 * for recurring payments and bot subscription payments only
 * @property-read bool $isRecurring Optional. True, if the payment is for a subscription
 * @property-read bool $isFirstRecurring Optional. True, if this is the first payment for a subscription
 * @property-read string $telegramPaymentChargeId Telegram payment identifier
 * @property-read string $providerPaymentChargeId Provider payment identifier
 **/
class SuccessfulPayment extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return [
            'currency',
            'totalAmount',
            'invoicePayload',
            'shippingOptionId',
            'orderInfo',
            'telegramPaymentChargeId',
            'providerPaymentChargeId',
            'subscriptionExpirationDate',
            'isRecurring',
            'isFirstRecurring'
        ];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'orderInfo' => OrderInfo::class,
        ];
    }
}
