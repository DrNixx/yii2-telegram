<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\LivePhoto;

/**
 * The paid media is a live photo.
 *
 * @link https://core.telegram.org/bots/api#paidmedialivephoto
 *
 * @property-read string $type Type of the paid media, always "live_photo"
 * @property-read LivePhoto $photo The live photo
 */
class PaidMediaLivePhoto extends PaidMedia
{
    public function attributes(): array
    {
        return ['type', 'photo'];
    }

    protected function subEntities(): array
    {
        return ['photo' => LivePhoto::class];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'live_photo';
        parent::__construct($config);
    }
}
