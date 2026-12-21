<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\payments\Gift;
use onix\telegram\entities\payments\Gifts;
use onix\telegram\entities\payments\SuccessfulPayment;

class BotApi8EntitiesTest extends Unit
{
    public function testGiftsCatalog(): void
    {
        $gifts = new Gifts([
            'gifts' => [
                [
                    'id' => 'gift-1',
                    'sticker' => [
                        'file_id' => 'sticker-file',
                        'file_unique_id' => 'sticker-unique',
                        'type' => 'regular',
                        'width' => 512,
                        'height' => 512,
                        'is_animated' => false,
                        'is_video' => false,
                    ],
                    'star_count' => 50,
                    'upgrade_star_count' => 100,
                    'is_premium' => true,
                    'has_colors' => true,
                    'total_count' => 1000,
                    'remaining_count' => 500,
                ],
            ],
        ]);

        self::assertCount(1, $gifts->gifts);
        self::assertInstanceOf(Gift::class, $gifts->gifts[0]);
        self::assertSame('gift-1', $gifts->gifts[0]->id);
        self::assertSame(50, $gifts->gifts[0]->starCount);
        self::assertSame(100, $gifts->gifts[0]->upgradeStarCount);
        self::assertSame('sticker-file', $gifts->gifts[0]->sticker->fileId);
    }

    public function testSuccessfulPaymentStarSubscriptionFields(): void
    {
        $payment = new SuccessfulPayment([
            'currency' => 'XTR',
            'total_amount' => 100,
            'invoice_payload' => 'payload',
            'telegram_payment_charge_id' => 'tg-charge',
            'provider_payment_charge_id' => 'provider-charge',
            'subscription_expiration_date' => 1700000000,
            'is_recurring' => true,
            'is_first_recurring' => true,
        ]);

        self::assertSame(1700000000, $payment->subscriptionExpirationDate);
        self::assertTrue($payment->isRecurring);
        self::assertTrue($payment->isFirstRecurring);
    }
}
