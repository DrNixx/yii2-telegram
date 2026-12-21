<?php

namespace onix\telegram\commands\admin;

use onix\telegram\commands\AdminCommand;
use onix\telegram\entities\ServerResponse;

/**
 * User "/cleanup" command
 *
 * Legacy SQL-based cleanup was removed together with the SQL storage.
 * The command is kept for backward compatibility and reports that cleanup
 * is not supported with the current MongoDB storage.
 */
class CleanupCommand extends AdminCommand
{
    /**
     * @var string
     */
    protected $name = 'cleanup';

    /**
     * @var string
     */
    protected $description = 'Clean up the database from old records';

    /**
     * @var string
     */
    protected $usage = '/cleanup';

    /**
     * @var string
     */
    protected $version = '1.1.0';

    /**
     * Command execute method
     *
     * @return ServerResponse
     */
    public function execute()
    {
        return $this->replyToUser('The /cleanup command is not supported with the current MongoDB storage.');
    }
}
