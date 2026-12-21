<?php

namespace onix\telegram\entities\poll;

use onix\telegram\entities\Entity;
use onix\telegram\entities\InputMediaLink;

/**
 * Describes media to be used in a poll.
 *
 * @link https://core.telegram.org/bots/api#inputpollmedia
 *
 * @property-read string|null $type Optional. Type of the media
 * @property-read string|null $media Optional. File identifier or URL of the media
 * @property-read InputMediaLink|null $link Optional. The link
 */
class InputPollMedia extends Entity
{
    public function attributes(): array
    {
        return ['type', 'media', 'link'];
    }

    protected function subEntities(): array
    {
        return ['link' => InputMediaLink::class];
    }
}
