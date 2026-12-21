<?php

namespace onix\telegram;

use onix\telegram\commands\Command;
use onix\telegram\entities\Update;

class UpdateRouter
{
    /** @var callable(string): ?Command */
    private $_commandObjectResolver;

    private string $_genericMessageCommand;

    /**
     * @param callable(string): ?Command $commandObjectResolver
     */
    public function __construct(callable $commandObjectResolver, string $genericMessageCommand = Telegram::GENERIC_MESSAGE_COMMAND)
    {
        $this->_commandObjectResolver = $commandObjectResolver;
        $this->_genericMessageCommand = $genericMessageCommand;
    }

    /**
     * Resolve the command name for the given update.
     */
    public function resolve(Update $update): string
    {
        $command = $this->_genericMessageCommand;

        $update_type = $update->getUpdateType();
        if ($update_type === 'message') {
            $message = $update->message;
            if ($message === null) {
                return $this->_genericMessageCommand;
            }

            $type = $message->getType();
            $command_tmp = $type === 'command'
                ? ($message->getCommand() ?? '')
                : self::getCommandFromType($type);

            $command_obj = ($this->_commandObjectResolver)($command_tmp);

            // Empty usage string denotes a non-executable command.
            if (
                ($command_obj === null && $type === 'command') ||
                ($command_obj !== null && $command_obj->getUsage() !== '')
            ) {
                $command = $command_tmp;
            }
        } elseif ($update_type !== null && $update_type !== '') {
            $command = self::getCommandFromType($update_type);
        }

        return $command;
    }

    /**
     * Get the command name from the command type.
     */
    public static function getCommandFromType(string $type): string
    {
        return self::ucfirstUnicode(str_replace('_', '', $type));
    }

    /**
     * Replace function `ucfirst` for UTF-8 characters in the class definition and commands.
     */
    private static function ucfirstUnicode(string $str, string $encoding = 'UTF-8'): string
    {
        return mb_strtoupper(mb_substr($str, 0, 1, $encoding), $encoding)
            . mb_strtolower(mb_substr($str, 1, mb_strlen($str), $encoding), $encoding);
    }
}
