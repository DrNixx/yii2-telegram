<?php

namespace onix\telegram\entities\rich;

/**
 * A block quotation.
 *
 * @link https://core.telegram.org/bots/api#richblockblockquotation
 */
class RichBlockQuotation extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'block_quotation';
        parent::__construct($config);
    }
}
