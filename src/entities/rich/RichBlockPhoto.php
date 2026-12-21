<?php

namespace onix\telegram\entities\rich;

/**
 * A photo block.
 *
 * @link https://core.telegram.org/bots/api#richblockphoto
 */
class RichBlockPhoto extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'photo';
        parent::__construct($config);
    }
}
