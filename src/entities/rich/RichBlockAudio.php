<?php

namespace onix\telegram\entities\rich;

/**
 * An audio block.
 *
 * @link https://core.telegram.org/bots/api#richblockaudio
 */
class RichBlockAudio extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'audio';
        parent::__construct($config);
    }
}
