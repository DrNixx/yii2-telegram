<?php

namespace onix\telegram\entities\payments;

/**
 * The paid media isn't available before the payment.
 *
 * @link https://core.telegram.org/bots/api#paidmediapreview
 *
 * @property-read string $type Type of the paid media, always "preview"
 * @property-read int|null $width Optional. Media width as defined by the sender
 * @property-read int|null $height Optional. Media height as defined by the sender
 * @property-read int|null $duration Optional. Media duration in seconds as defined by the sender
 */
class PaidMediaPreview extends PaidMedia
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['type', 'width', 'height', 'duration'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'preview';
        parent::__construct($config);
    }
}
