<?php

namespace onix\telegram\entities\rich;

/**
 * Hashtag.
 *
 * @link https://core.telegram.org/bots/api#richtexthashtag
 */
class RichTextHashtag extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'hashtag';
        parent::__construct($config);
    }
}
