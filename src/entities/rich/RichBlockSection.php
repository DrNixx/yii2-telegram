<?php

namespace onix\telegram\entities\rich;

/**
 * A section block.
 *
 * @link https://core.telegram.org/bots/api#richblocksection
 */
class RichBlockSection extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'section';
        parent::__construct($config);
    }
}
