<?php

namespace onix\telegram;

use onix\telegram\entities\ServerResponse;
use onix\telegram\entities\Update;
use onix\telegram\storage\StorageInterface;

class UpdateService
{
    private UpdateRouter $_router;
    private UpdateDeduplicator $_deduplicator;

    /** @var callable(string): ?ServerResponse */
    private $_commandExecutor;

    /**
     * @param StorageInterface $storage
     * @param UpdateRouter $router
     * @param callable(string): ?ServerResponse $commandExecutor
     */
    public function __construct(StorageInterface $storage, UpdateRouter $router, callable $commandExecutor)
    {
        $this->_router = $router;
        $this->_deduplicator = new UpdateDeduplicator($storage);
        $this->_commandExecutor = $commandExecutor;
    }

    /**
     * Route, deduplicate, register and execute the update.
     */
    public function process(Update $update): ?ServerResponse
    {
        $command = $this->_router->resolve($update);

        if ($this->_deduplicator->isDuplicate($update)) {
            \Yii::debug('Duplicate update received, processing aborted!', 'telegram');
            return new ServerResponse(['ok' => true, 'result' => true]);
        }

        $this->_deduplicator->register($update);

        return ($this->_commandExecutor)($command);
    }
}
