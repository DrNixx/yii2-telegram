<?php

namespace onix\telegram\entities\rich;

/**
 * A location block.
 *
 * @link https://core.telegram.org/bots/api#richblocklocation
 */
class RichBlockLocation extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'location';
        parent::__construct($config);
    }
}
