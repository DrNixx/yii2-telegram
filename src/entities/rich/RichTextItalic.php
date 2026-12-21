<?php

namespace onix\telegram\entities\rich;

/**
 * Italic text.
 *
 * @link https://core.telegram.org/bots/api#richtextitalic
 */
class RichTextItalic extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'italic';
        parent::__construct($config);
    }
}
