<?php

namespace onix\telegram\entities\rich;

/**
 * An expandable block quotation.
 *
 * @link https://core.telegram.org/bots/api#richblockeexpandableblockquotation
 */
class RichBlockExpandableBlockQuotation extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'expandable_block_quotation';
        parent::__construct($config);
    }
}
