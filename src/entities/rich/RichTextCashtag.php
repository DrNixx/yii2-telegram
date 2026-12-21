<?php

namespace onix\telegram\entities\rich;

/**
 * Cashtag.
 *
 * @link https://core.telegram.org/bots/api#richtextcashtag
 */
class RichTextCashtag extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'cashtag';
        parent::__construct($config);
    }
}
