<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\PhotoSize;

/**
 * The paid media is a photo.
 *
 * @link https://core.telegram.org/bots/api#paidmediaphoto
 *
 * @property-read string $type Type of the paid media, always "photo"
 * @property-read PhotoSize[] $photo The photo
 */
class PaidMediaPhoto extends PaidMedia
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['type', 'photo'];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'photo' => [PhotoSize::class],
        ];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'photo';
        parent::__construct($config);
    }
}
