<?php

namespace onix\telegram\entities\rich;

/**
 * Mention of a user by username.
 *
 * @link https://core.telegram.org/bots/api#richtextmention
 */
class RichTextMention extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'mention';
        parent::__construct($config);
    }
}
