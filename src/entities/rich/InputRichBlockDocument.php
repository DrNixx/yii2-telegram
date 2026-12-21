<?php

namespace onix\telegram\entities\rich;

/**
 * Describes a document block to be sent in a rich message.
 *
 * @link https://core.telegram.org/bots/api#inputrichblockdocument
 */
class InputRichBlockDocument extends RichBlock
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
