<?php

namespace onix\telegram\entities;

/**
 * Represents a link.
 *
 * @link https://core.telegram.org/bots/api#link
 *
 * @property-read string $url The URL of the link
 */
class Link extends Entity
{
    public function attributes(): array
    {
        return ['url'];
    }
}
