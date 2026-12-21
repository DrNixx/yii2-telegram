<?php

namespace onix\telegram\entities\rich;

/**
 * Plain text.
 *
 * @link https://core.telegram.org/bots/api#richtextplain
 */
class RichTextPlain extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'plain';
        parent::__construct($config);
    }
}
