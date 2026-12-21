<?php

namespace onix\telegram\entities\rich;

/**
 * A venue block.
 *
 * @link https://core.telegram.org/bots/api#richblockvenue
 */
class RichBlockVenue extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'venue';
        parent::__construct($config);
    }
}
