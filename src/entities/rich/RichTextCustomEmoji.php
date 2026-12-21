<?php

namespace onix\telegram\entities\rich;

/**
 * Custom emoji.
 *
 * @link https://core.telegram.org/bots/api#richtextcustom_emoji
 */
class RichTextCustomEmoji extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'custom_emoji';
        parent::__construct($config);
    }
}
