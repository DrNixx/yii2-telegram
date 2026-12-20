<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\File;

class FileTest extends Unit
{
    /**
     * @var array
     */
    private $_data;

    public function setUp(): void
    {
        $this->_data = [
            'file_id'   => (int) mt_rand(1, 99),
            'file_size' => (int) mt_rand(100, 99999),
            'file_path' => 'home' . DIRECTORY_SEPARATOR . 'phpunit',
        ];
    }

    public function testInstance()
    {
        $file = new File($this->_data);
        $this->assertInstanceOf(File::class, $file);
    }

    public function testGetFileId()
    {
        $file = new File($this->_data);
        $id   = $file->fileId;
        $this->assertIsInt($id);
        $this->assertEquals($this->_data['file_id'], $id);
    }

    public function testGetFileSize()
    {
        $file = new File($this->_data);
        $size = $file->fileSize;
        $this->assertIsInt($size);
        $this->assertEquals($this->_data['file_size'], $size);
    }

    public function testGetFilePath()
    {
        $file = new File($this->_data);
        $path = $file->filePath;
        $this->assertEquals($this->_data['file_path'], $path);
    }

    public function testGetFileSizeWithoutData()
    {
        unset($this->_data['file_size']);
        $file = new File($this->_data);
        $id   = $file->fileSize;
        $this->assertNull($id);
    }

    public function testGetFilePathWithoutData()
    {
        unset($this->_data['file_path']);
        $file = new File($this->_data);
        $path = $file->filePath;
        $this->assertNull($path);
    }
}
