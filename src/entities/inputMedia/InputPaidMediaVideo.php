<?php

namespace onix\telegram\entities\inputMedia;

use yii\helpers\ArrayHelper;

/**
 * The paid media to send is a video.
 *
 * @link https://core.telegram.org/bots/api#inputpaidmediavideo
 *
 * @property string|null $thumb Optional. Thumbnail of the file sent
 * @property int|null $width Optional. Video width
 * @property int|null $height Optional. Video height
 * @property int|null $duration Optional. Video duration
 * @property bool|null $supportsStreaming Optional. Pass True if the uploaded video is suitable for streaming
 * @property string|null $cover Optional. Cover for the video in the message. Pass a file_id to send a file that exists
 * on the Telegram servers, pass an HTTP URL for Telegram to get a file from the Internet, or pass
 * "attach://<file_attach_name>" to upload a new one
 * @property int|null $startTimestamp Optional. Start timestamp for the video in the message
 */
class InputPaidMediaVideo extends InputPaidMedia
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ArrayHelper::merge(
            parent::attributes(),
            ['thumb', 'width', 'height', 'duration', 'supportsStreaming', 'cover', 'startTimestamp']
        );
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'video';
        parent::__construct($config);
    }
}
