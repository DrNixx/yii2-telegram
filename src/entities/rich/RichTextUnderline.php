<?php

namespace onix\telegram\entities\rich;

/**
 * Underlined text.
 *
 * @link https://core.telegram.org/bots/api#richtextunderline
 */
class RichTextUnderline extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'underline';
        parent::__construct($config);
    }
}
