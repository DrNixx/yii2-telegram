<?php

namespace onix\telegram;

use onix\telegram\entities\ServerResponse;
use onix\telegram\exceptions\TelegramException;

class WebhookManager
{
    private Request $_request;

    public function __construct(Request $request)
    {
        $this->_request = $request;
    }

    /**
     * Set webhook for bot.
     *
     * @param string $url
     * @param array<string, mixed> $data Optional parameters.
     *
     * @return ServerResponse
     *
     * @throws TelegramException
     */
    public function setWebhook(string $url, array $data = []): ServerResponse
    {
        if (empty($url)) {
            throw new TelegramException('Hook url is empty!');
        }

        $data = array_intersect_key($data, array_flip([
            'certificate',
            'max_connections',
            'allowed_updates',
        ]));
        $data['url'] = $url;

        // If the certificate is passed as a path, encode and add the file to the data array.
        if (!empty($data['certificate']) && is_string($data['certificate'])) {
            $data['certificate'] = new \CURLFile($data['certificate']);
        }

        $result = $this->_request->setWebhook($data);

        if (!$result->isOk()) {
            throw new TelegramException(
                'Webhook was not set! Error: ' . $result->errorCode . ' ' . $result->description
            );
        }

        return $result;
    }

    /**
     * Delete any assigned webhook.
     *
     * @return ServerResponse
     *
     * @throws TelegramException
     */
    public function deleteWebhook(): ServerResponse
    {
        $result = $this->_request->deleteWebhook();

        if (!$result->isOk()) {
            throw new TelegramException(
                'Webhook was not deleted! Error: ' . $result->errorCode . ' ' . $result->description
            );
        }

        return $result;
    }
}
