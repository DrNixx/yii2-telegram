<?php

namespace onix\telegram\entities\rich;

/**
 * A document block.
 *
 * @link https://core.telegram.org/bots/api#richblockdocument
 */
class RichBlockDocument extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'document';
        parent::__construct($config);
    }
}
