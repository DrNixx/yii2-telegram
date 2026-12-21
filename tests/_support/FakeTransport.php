<?php

namespace onix\telegram\tests\support;

use yii\httpclient\Client;
use yii\httpclient\Response;
use yii\httpclient\Transport;

/**
 * Test HTTP transport returning canned or default successful responses.
 */
class FakeTransport extends Transport
{
    /** @var array<int, array<string, mixed>> */
    private array $_responses = [];

    /** @var \yii\httpclient\Request[] */
    private array $_requests = [];

    /**
     * @param array<string, mixed> $data
     */
    public function appendResponse(array $data): void
    {
        $this->_responses[] = $data;
    }

    /**
     * @return \yii\httpclient\Request[]
     */
    public function getRequests(): array
    {
        return $this->_requests;
    }

    /**
     * @inheritdoc
     */
    public function send($request)
    {
        $this->_requests[] = $request;
        $data = array_shift($this->_responses) ?? ['ok' => true, 'result' => true];

        $response = new Response();
        $response->client = $request->client;
        $response->setHeaders(['http-code' => 200]);
        $response->setFormat(Client::FORMAT_JSON);
        $response->setData($data);

        return $response;
    }
}
