<?php

namespace onix\telegram\entities\rich;

/**
 * Rich message content represented by blocks.
 *
 * @link https://core.telegram.org/bots/api#inputmessagecontentblocks
 *
 * @property-read string $type Type of the content, always "blocks"
 * @property-read array<int, mixed> $blocks Blocks of the message
 */
class InputMessageContentBlocks extends InputMessageContent
{
    public function attributes(): array
    {
        return ['type', 'blocks'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'blocks';
        parent::__construct($config);
    }
}
