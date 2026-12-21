<?php

namespace onix\telegram\entities\inputMedia;

use onix\telegram\entities\Entity;

/**
 * This object describes the paid media to be sent. Currently, it can be one of:
 * - {@see InputPaidMediaPhoto InputPaidMediaPhoto}
 * - {@see InputPaidMediaVideo InputPaidMediaVideo}
 *
 * @link https://core.telegram.org/bots/api#inputpaidmedia
 *
 * @property-read string $type Type of the media, must be one of "photo", "video"
 * @property string $media File to send. Pass a file_id to send a file that exists on the Telegram servers
 * (recommended), pass an HTTP URL for Telegram to get a file from the Internet, or pass "attach://<file_attach_name>"
 * to upload a new one using multipart/form-data under <file_attach_name> name
 */
abstract class InputPaidMedia extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['type', 'media'];
    }

    public function getMedia(): mixed
    {
        return parent::__get('media');
    }
}
