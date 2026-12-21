<?php

namespace onix\telegram\entities\rich;

/**
 * Spoiler text.
 *
 * @link https://core.telegram.org/bots/api#richtextspoiler
 */
class RichTextSpoiler extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'spoiler';
        parent::__construct($config);
    }
}
