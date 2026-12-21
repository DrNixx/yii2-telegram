<?php

namespace onix\telegram\entities\rich;

/**
 * Monospace text.
 *
 * @link https://core.telegram.org/bots/api#richtextcode
 */
class RichTextCode extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'code';
        parent::__construct($config);
    }
}
