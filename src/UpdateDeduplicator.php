<?php

namespace onix\telegram;

use onix\telegram\entities\Update;
use onix\telegram\storage\StorageInterface;

class UpdateDeduplicator
{
    private StorageInterface $_storage;

    public function __construct(StorageInterface $storage)
    {
        $this->_storage = $storage;
    }

    /**
     * Check whether the update was already processed.
     */
    public function isDuplicate(Update $update): bool
    {
        return $this->_storage->telegramUpdateSelect($update->updateId) !== null;
    }

    /**
     * Register the update as processed.
     */
    public function register(Update $update): bool
    {
        return $this->_storage->insertUpdateRequest($update);
    }
}
