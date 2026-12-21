<?php

namespace onix\telegram\entities\rich;

/**
 * A heading block.
 *
 * @link https://core.telegram.org/bots/api#richblockheading
 */
class RichBlockHeading extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'heading';
        parent::__construct($config);
    }
}
