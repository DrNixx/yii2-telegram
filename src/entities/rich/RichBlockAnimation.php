<?php

namespace onix\telegram\entities\rich;

/**
 * An animation block.
 *
 * @link https://core.telegram.org/bots/api#richblockanimation
 */
class RichBlockAnimation extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'animation';
        parent::__construct($config);
    }
}
