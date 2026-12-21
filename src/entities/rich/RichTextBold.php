<?php

namespace onix\telegram\entities\rich;

/**
 * Bold text.
 *
 * @link https://core.telegram.org/bots/api#richtextbold
 */
class RichTextBold extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'bold';
        parent::__construct($config);
    }
}
