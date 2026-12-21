<?php

namespace onix\telegram;

use onix\telegram\exceptions\TelegramException;
use onix\telegram\storage\StorageInterface;
use yii\helpers\ArrayHelper;

/**
 * Delays Telegram API requests to prevent exceeding API limits.
 */
class RequestLimiterGuard
{
    private StorageInterface $_storage;

    /** @var callable(int): void */
    private $_sleep;

    private bool $_enabled = true;

    private int|float $_interval = 60;

    /**
     * @param StorageInterface $storage
     * @param callable(int): void|null $sleep
     */
    public function __construct(StorageInterface $storage, ?callable $sleep = null)
    {
        $this->_storage = $storage;
        $this->_sleep = $sleep ?? static function (int $microseconds): void {
            usleep($microseconds);
        };
    }

    public function getStorage(): StorageInterface
    {
        return $this->_storage;
    }

    public function isEnabled(): bool
    {
        return $this->_enabled;
    }

    public function getInterval(): int|float
    {
        return $this->_interval;
    }

    /**
     * Enable/disable limiter and configure its options.
     *
     * @param bool $enable
     * @param array<string, mixed> $options
     *
     * @throws TelegramException
     */
    public function setLimiter(bool $enable = true, array $options = []): void
    {
        $options_default = [
            'interval' => 1,
        ];

        $options = ArrayHelper::merge($options_default, $options);

        $interval = $options['interval'];
        if (!is_numeric($interval) || $interval <= 0) {
            throw new TelegramException('Interval must be a number and must be greater than zero!');
        }

        $this->_interval = (float) $interval;
        $this->_enabled = $enable;
    }

    /**
     * Delay the request if needed, then register it in storage.
     *
     * @param string $action
     * @param array<string, mixed> $data
     *
     * @throws TelegramException
     */
    public function limit(string $action, array $data = []): void
    {
        if (!$this->_enabled) {
            return;
        }

        $chat_id = $data['chat_id'] ?? null;
        $inline_message_id = $data['inline_message_id'] ?? null;

        if (($chat_id || $inline_message_id) && ApiSpec::isLimitedMethod($action)) {
            $timeout = 60;

            while (true) {
                if ($timeout <= 0) {
                    throw new TelegramException('Timed out while waiting for a request spot!');
                }

                if (!($requests = $this->_storage->getTelegramRequestCount($chat_id, $inline_message_id))) {
                    break;
                }

                // Make sure we're handling integers here.
                $requests = array_map('intval', $requests);

                // No more than one message per second inside a particular chat
                $chat_per_second = ($requests['LIMIT_PER_SEC'] === 0);

                // No more than 30 messages per second to different chats
                $global_per_second = ($requests['LIMIT_PER_SEC_ALL'] < 30);

                // No more than 20 messages per minute in groups and channels
                $groups_per_minute = (
                    ((is_numeric($chat_id) && $chat_id > 0) || $inline_message_id !== null) ||
                    ((!is_numeric($chat_id) || $chat_id < 0) && $requests['LIMIT_PER_MINUTE'] < 20)
                );

                if ($chat_per_second && $global_per_second && $groups_per_minute) {
                    break;
                }

                $timeout--;
                ($this->_sleep)((int) ($this->_interval * 1000000));
            }

            $this->_storage->insertTelegramRequest($action, $data);
        }
    }
}
