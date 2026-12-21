<?php

namespace onix\telegram\entities\rich;

/**
 * Sequence of rich text nodes.
 *
 * @link https://core.telegram.org/bots/api#richtextsequence
 */
class RichTextSequence extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'sequence';
        parent::__construct($config);
    }
}
