<?php

namespace onix\telegram\entities\rich;

/**
 * A live photo block.
 *
 * @link https://core.telegram.org/bots/api#richblocklivephoto
 */
class RichBlockLivePhoto extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'live_photo';
        parent::__construct($config);
    }
}
