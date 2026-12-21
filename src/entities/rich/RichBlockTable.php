<?php

namespace onix\telegram\entities\rich;

/**
 * A table block.
 *
 * @link https://core.telegram.org/bots/api#richblocktable
 */
class RichBlockTable extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'table';
        parent::__construct($config);
    }
}
