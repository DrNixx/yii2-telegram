<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\entities\Update;
use onix\telegram\tests\support\InMemoryStorage;
use onix\telegram\UpdateDeduplicator;

class UpdateDeduplicatorTest extends Unit
{
    public function testDetectsDuplicateUpdate(): void
    {
        $storage = new InMemoryStorage();
        $dedup = new UpdateDeduplicator($storage);
        $update = new Update(['update_id' => 100]);
        $this->assertFalse($dedup->isDuplicate($update));
        $this->assertTrue($dedup->register($update));
        $this->assertTrue($dedup->isDuplicate($update));
        $other = new Update(['update_id' => 101]);
        $this->assertFalse($dedup->isDuplicate($other));
    }
}
