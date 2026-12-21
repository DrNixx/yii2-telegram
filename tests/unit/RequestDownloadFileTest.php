<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\entities\File;
use onix\telegram\exceptions\TelegramException;
use onix\telegram\Request;
use onix\telegram\Telegram;
use yii\httpclient\Client;
use yii\httpclient\Response;
use yii\httpclient\Transport;

class RequestDownloadFileTest extends Unit
{
    /** @var string */
    private string $_tmpDir;

    /** @var string */
    private string $_originalDownloadPath;

    protected function setUp(): void
    {
        parent::setUp();
        /** @var Telegram $telegram */
        $telegram = \Yii::$app->get('telegram');
        $this->_originalDownloadPath = $telegram->downloadPath;
        $this->_tmpDir = sys_get_temp_dir() . '/tg-download-' . uniqid('', true);
        $telegram->downloadPath = $this->_tmpDir;
    }

    protected function tearDown(): void
    {
        /** @var Telegram $telegram */
        $telegram = \Yii::$app->get('telegram');
        $telegram->downloadPath = $this->_originalDownloadPath;
        if (is_dir($this->_tmpDir)) {
            $this->removeDir($this->_tmpDir);
        }
        parent::tearDown();
    }

    public function testDownloadFileRejectsPathTraversal(): void
    {
        /** @var Telegram $telegram */
        $telegram = \Yii::$app->get('telegram');

        $request = new Request([
            'telegram' => $telegram,
            'limiter_enabled' => false,
        ]);

        $file = new File([
            'file_id' => 'id',
            'file_unique_id' => 'uid',
            'file_path' => '../evil.txt',
        ]);

        try {
            $request->downloadFile($file);
            $this->fail('Expected TelegramException');
        } catch (TelegramException $e) {
            $this->assertSame('Invalid file path!', $e->getMessage());
        }

        $this->assertFileDoesNotExist(dirname($this->_tmpDir) . '/evil.txt');
    }

    public function testDownloadFileSavesFileForValidPath(): void
    {
        /** @var Telegram $telegram */
        $telegram = \Yii::$app->get('telegram');

        $transport = new class extends Transport {
            /**
             * @inheritdoc
             * @return Response
             */
            public function send($request)
            {
                $outputFile = $request->getOutputFile();
                if (is_resource($outputFile)) {
                    fwrite($outputFile, 'downloaded');
                }

                $response = new Response();
                $response->client = $request->client;
                $response->setHeaders(['http-code' => 200]);
                $response->setFormat(Client::FORMAT_JSON);
                $response->setData(['ok' => true, 'result' => true]);

                return $response;
            }
        };

        $request = new Request([
            'telegram' => $telegram,
            'client' => new Client(['transport' => $transport]),
            'limiter_enabled' => false,
        ]);

        $file = new File([
            'file_id' => 'id',
            'file_unique_id' => 'uid',
            'file_path' => 'photos/file.jpg',
        ]);

        $this->assertTrue($request->downloadFile($file));

        $target = $this->_tmpDir . '/photos/file.jpg';
        $this->assertFileExists($target);
        $this->assertSame('downloaded', file_get_contents($target));
    }

    private function removeDir(string $dir): void
    {
        $items = scandir($dir);
        if ($items === false) {
            return;
        }
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path)) {
                $this->removeDir($path);
            } else {
                @unlink($path);
            }
        }
        @rmdir($dir);
    }
}
