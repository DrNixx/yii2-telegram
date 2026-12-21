<?php

namespace onix\telegram\entities\rich;

/**
 * Email address.
 *
 * @link https://core.telegram.org/bots/api#richtextemail
 */
class RichTextEmail extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'email';
        parent::__construct($config);
    }
}
