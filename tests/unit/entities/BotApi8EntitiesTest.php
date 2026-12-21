<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\payments\Gift;
use onix\telegram\entities\payments\Gifts;
use onix\telegram\entities\payments\SuccessfulPayment;
use onix\telegram\entities\payments\AffiliateInfo;
use onix\telegram\entities\payments\RevenueWithdrawalStateSucceeded;
use onix\telegram\entities\payments\StarTransaction;
use onix\telegram\entities\payments\TransactionPartnerAffiliateProgram;
use onix\telegram\entities\payments\TransactionPartnerFragment;
use onix\telegram\entities\payments\TransactionPartnerUser;
use onix\telegram\entities\inputMedia\InputPaidMediaVideo;
use onix\telegram\entities\payments\PaidMediaInfo;
use onix\telegram\entities\payments\PaidMediaPhoto;
use onix\telegram\entities\payments\PaidMediaPreview;
use onix\telegram\entities\payments\PaidMediaVideo;
use onix\telegram\entities\PreparedInlineMessage;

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

    public function testTransactionPartnerFactoryAndStarTransaction(): void
    {
        $transaction = new StarTransaction([
            'id' => 'tx-1',
            'amount' => 100,
            'nanostar_amount' => 500,
            'date' => 1700000000,
            'source' => [
                'type' => 'user',
                'user' => ['id' => 42, 'first_name' => 'John'],
                'affiliate' => [
                    'commission_per_mille' => 100,
                    'amount' => 10,
                ],
                'subscription_period' => 30,
            ],
            'receiver' => [
                'type' => 'affiliate_program',
                'commission_per_mille' => 50,
            ],
        ]);

        self::assertInstanceOf(TransactionPartnerUser::class, $transaction->source);
        /** @var TransactionPartnerUser $source */
        $source = $transaction->source;
        self::assertSame(42, $source->user->id);
        self::assertInstanceOf(AffiliateInfo::class, $source->affiliate);
        self::assertSame(30, $source->subscriptionPeriod);
        self::assertInstanceOf(TransactionPartnerAffiliateProgram::class, $transaction->receiver);

        $fragment = new TransactionPartnerFragment([
            'withdrawal_state' => [
                'type' => 'succeeded',
                'date' => 1700000001,
                'url' => 'https://fragment.com/tx/1',
            ],
        ]);
        self::assertInstanceOf(RevenueWithdrawalStateSucceeded::class, $fragment->withdrawalState);
        self::assertSame('https://fragment.com/tx/1', $fragment->withdrawalState->url);
    }

    public function testPaidMediaInfoAndInputPaidMedia(): void
    {
        $info = new PaidMediaInfo([
            'star_count' => 5,
            'paid_media' => [
                [
                    'type' => 'preview',
                    'width' => 640,
                    'height' => 480,
                    'duration' => 10,
                ],
                [
                    'type' => 'photo',
                    'photo' => [
                        [
                            'file_id' => 'photo-1',
                            'file_unique_id' => 'photo-u1',
                            'width' => 100,
                            'height' => 100,
                        ],
                    ],
                ],
                [
                    'type' => 'video',
                    'video' => [
                        'file_id' => 'video-1',
                        'file_unique_id' => 'video-u1',
                        'width' => 100,
                        'height' => 100,
                        'duration' => 10,
                    ],
                ],
            ],
        ]);

        self::assertSame(5, $info->starCount);
        self::assertCount(3, $info->paidMedia);
        self::assertInstanceOf(PaidMediaPreview::class, $info->paidMedia[0]);
        self::assertInstanceOf(PaidMediaPhoto::class, $info->paidMedia[1]);
        self::assertInstanceOf(PaidMediaVideo::class, $info->paidMedia[2]);
        /** @var PaidMediaVideo $video */
        $video = $info->paidMedia[2];
        self::assertSame('video-1', $video->video->fileId);

        $inputVideo = new InputPaidMediaVideo([
            'media' => 'attach://video',
            'cover' => 'attach://cover',
            'start_timestamp' => 3,
            'width' => 640,
            'height' => 480,
            'duration' => 10,
            'supports_streaming' => true,
        ]);

        self::assertSame('video', $inputVideo->type);
        self::assertSame('attach://video', $inputVideo->media);
        self::assertSame('attach://cover', $inputVideo->cover);
        self::assertSame(3, $inputVideo->startTimestamp);
    }

    public function testPreparedInlineMessage(): void
    {
        $message = new PreparedInlineMessage(['id' => 'prepared-1', 'expiration_date' => 1700000000]);

        self::assertSame('prepared-1', $message->id);
        self::assertSame(1700000000, $message->expirationDate);
    }
}
