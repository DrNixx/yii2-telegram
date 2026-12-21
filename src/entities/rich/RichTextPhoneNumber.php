<?php

namespace onix\telegram\entities\rich;

/**
 * Phone number.
 *
 * @link https://core.telegram.org/bots/api#richtextphone_number
 */
class RichTextPhoneNumber extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'phone_number';
        parent::__construct($config);
    }
}
