<?php

namespace onix\telegram\commands\system;

use onix\telegram\commands\SystemCommand;

/**
 * Generic command
 */
class GenericCommand extends SystemCommand
{
    /**
     * @var string
     */
    protected $name = 'generic';

    /**
     * @var string
     */
    protected $description = 'Handles generic commands or is executed by default when a command is not found';

    /**
     * @var string
     */
    protected $version = '1.1.0';

    /**
     * @inheritdoc
     */
    protected $show_in_help = false;
}
