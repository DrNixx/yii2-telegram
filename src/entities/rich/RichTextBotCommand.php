<?php

namespace onix\telegram\entities\rich;

/**
 * Bot command.
 *
 * @link https://core.telegram.org/bots/api#richtextbot_command
 */
class RichTextBotCommand extends RichText
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'bot_command';
        parent::__construct($config);
    }
}
