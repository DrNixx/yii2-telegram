<?php

namespace onix\telegram\entities\rich;

/**
 * Describes a block of buttons in a rich message.
 *
 * @link https://core.telegram.org/bots/api#richblockbuttons
 */
class RichBlockButtons extends RichBlock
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
