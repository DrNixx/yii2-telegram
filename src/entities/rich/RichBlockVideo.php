<?php

namespace onix\telegram\entities\rich;

/**
 * A video block.
 *
 * @link https://core.telegram.org/bots/api#richblockvideo
 */
class RichBlockVideo extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'video';
        parent::__construct($config);
    }
}
