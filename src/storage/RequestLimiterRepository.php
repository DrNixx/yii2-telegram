<?php

namespace onix\telegram\storage;

use MongoDB\BSON\UTCDateTime;
use onix\telegram\exceptions\TelegramException;
use onix\telegram\models\RequestLimiter;
use yii\mongodb\Exception as MongoDbException;

class RequestLimiterRepository
{
    use StorageHelpers;

    /**
     * Insert Telegram API request in db
     *
     * @param string $method
     * @param array<string, mixed> $data
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     */
    public function insertTelegramRequest(string $method, array $data): bool
    {
        $chat_id = $data['chat_id'] ?? null;
        $inline_message_id = $data['inline_message_id'] ?? null;

        $limiter = new RequestLimiter();
        $limiter->chatId = $chat_id;
        $limiter->inlineMessageId = $inline_message_id;
        $limiter->method = $method;

        if (!$limiter->save()) {
            \Yii::warning(['Request limiter save error', $limiter->errors], 'telegram');
            throw new TelegramException(self::getRepoError('Request limiter save error', $limiter));
        }

        return true;
    }

    /**
     * Get Telegram API request count for current chat / message
     *
     * @param int|string|null $chat_id Chat id or @channel username
     * @param string|null $inline_message_id
     *
     * @return array<string, int> Array containing TOTAL and CURRENT fields or false on invalid arguments
     * @throws MongoDbException
     */
    public function getTelegramRequestCount(int|string|null $chat_id = null, ?string $inline_message_id = null): array
    {
        $date = new UTCDateTime();
        $date_minute = new UTCDateTime($date->toDateTime()->modify('-1 minute'));

        return [
            'LIMIT_PER_SEC_ALL' => count(RequestLimiter::find()
                ->where(['>=', 'date', $date])
                ->select(['chatId'])
                ->distinct('chatId')),
            'LIMIT_PER_SEC' => RequestLimiter::find()
                ->where(['>=', 'date', $date_minute])
                ->andWhere([
                    'or',
                    ['chatId' => $chat_id, 'inlineMessageId' => null],
                    ['chatId' => null, 'inlineMessageId' => $inline_message_id],
                ])
                ->count(),
            'LIMIT_PER_MINUTE' => RequestLimiter::find()
                ->where(['>=', 'date', $date_minute])
                ->andWhere(['chatId' => $chat_id])
                ->count()
        ];
    }
}
