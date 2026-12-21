<?php

namespace onix\telegram\entities\rich;

/**
 * A contact block.
 *
 * @link https://core.telegram.org/bots/api#richblockcontact
 */
class RichBlockContact extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'contact';
        parent::__construct($config);
    }
}
