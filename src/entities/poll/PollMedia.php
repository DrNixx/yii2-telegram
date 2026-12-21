<?php

namespace onix\telegram\entities\poll;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Link;

/**
 * Describes media in a poll.
 *
 * @link https://core.telegram.org/bots/api#pollmedia
 *
 * @property-read string|null $type Optional. Type of the media
 * @property-read Link|null $link Optional. The link
 * @property-read string|null $media Optional. File identifier or URL of the media
 */
class PollMedia extends Entity
{
    public function attributes(): array
    {
        return ['type', 'link', 'media'];
    }

    protected function subEntities(): array
    {
        return ['link' => Link::class];
    }
}
