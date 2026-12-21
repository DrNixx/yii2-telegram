<?php

namespace onix\telegram\entities;

/**
 * Represents a link to be sent as media.
 *
 * @link https://core.telegram.org/bots/api#inputmedialink
 *
 * @property-read string $url The URL of the link
 */
class InputMediaLink extends Entity
{
    public function attributes(): array
    {
        return ['url'];
    }
}
