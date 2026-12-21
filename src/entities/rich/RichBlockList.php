<?php

namespace onix\telegram\entities\rich;

/**
 * A list block.
 *
 * @link https://core.telegram.org/bots/api#richblocklist
 */
class RichBlockList extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'list';
        parent::__construct($config);
    }
}
