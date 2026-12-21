<?php

namespace onix\telegram\entities\rich;

/**
 * Describes an expandable block quotation to be sent in a rich message.
 *
 * @link https://core.telegram.org/bots/api#inputrichblockexpandableblockquotation
 */
class InputRichBlockExpandableBlockQuotation extends RichBlock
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
