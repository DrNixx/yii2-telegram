<?php

namespace onix\telegram\entities\rich;

/**
 * TON address.
 *
 * @link https://core.telegram.org/bots/api#richtextton_address
 */
class RichTextTonAddress extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'ton_address';
        parent::__construct($config);
    }
}
