<?php

namespace onix\telegram\entities\inputMedia;

use yii\helpers\ArrayHelper;

/**
 * The paid media to send is a live photo.
 *
 * @link https://core.telegram.org/bots/api#inputpaidmedialivephoto
 *
 * @property string|null $photo Optional. The photo of the live photo
 */
class InputPaidMediaLivePhoto extends InputPaidMedia
{
    public function attributes(): array
    {
        return ArrayHelper::merge(parent::attributes(), ['photo']);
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
