<?php

namespace onix\telegram\entities\rich;

/**
 * Preformatted text.
 *
 * @link https://core.telegram.org/bots/api#richtextpre
 */
class RichTextPre extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'pre';
        parent::__construct($config);
    }
}
