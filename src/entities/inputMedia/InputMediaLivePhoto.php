<?php

namespace onix\telegram\entities\inputMedia;

use yii\helpers\ArrayHelper;

/**
 * Represents a live photo to be sent.
 *
 * @link https://core.telegram.org/bots/api#inputmedialivephoto
 *
 * @property string|null $photo Optional. The photo of the live photo
 */
class InputMediaLivePhoto extends InputEntity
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
