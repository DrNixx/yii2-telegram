<?php

namespace onix\telegram\entities\rich;

/**
 * A paragraph block.
 *
 * @link https://core.telegram.org/bots/api#richblockparagraph
 */
class RichBlockParagraph extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'paragraph';
        parent::__construct($config);
    }
}
