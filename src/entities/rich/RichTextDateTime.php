<?php

namespace onix\telegram\entities\rich;

/**
 * Formatted date and time.
 *
 * @link https://core.telegram.org/bots/api#richtextdate_time
 */
class RichTextDateTime extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'date_time';
        parent::__construct($config);
    }
}
