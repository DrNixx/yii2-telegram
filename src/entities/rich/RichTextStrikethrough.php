<?php

namespace onix\telegram\entities\rich;

/**
 * Strikethrough text.
 *
 * @link https://core.telegram.org/bots/api#richtextstrikethrough
 */
class RichTextStrikethrough extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'strikethrough';
        parent::__construct($config);
    }
}
