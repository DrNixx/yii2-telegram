<?php

namespace onix\telegram\entities\rich;

/**
 * Describes a block of input buttons in a rich message to be sent.
 *
 * @link https://core.telegram.org/bots/api#inputrichblockbuttons
 */
class InputRichBlockButtons extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'buttons';
        parent::__construct($config);
    }
}
