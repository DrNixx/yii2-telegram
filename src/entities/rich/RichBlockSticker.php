<?php

namespace onix\telegram\entities\rich;

/**
 * A sticker block.
 *
 * @link https://core.telegram.org/bots/api#richblocksticker
 */
class RichBlockSticker extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'sticker';
        parent::__construct($config);
    }
}
