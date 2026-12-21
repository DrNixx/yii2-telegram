<?php

namespace onix\telegram\entities\rich;

/**
 * Mention of a user by identifier.
 *
 * @link https://core.telegram.org/bots/api#richtexttext_mention
 */
class RichTextTextMention extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'text_mention';
        parent::__construct($config);
    }
}
