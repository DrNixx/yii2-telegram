<?php

namespace onix\telegram\entities\rich;

/**
 * URL.
 *
 * @link https://core.telegram.org/bots/api#richtexturl
 */
class RichTextUrl extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'url';
        parent::__construct($config);
    }
}
