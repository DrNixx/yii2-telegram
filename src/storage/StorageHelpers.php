<?php

namespace onix\telegram\storage;

use MongoDB\BSON\UTCDateTime;
use yii\db\BaseActiveRecord;

trait StorageHelpers
{
    protected static function getRepoError(string $msg, BaseActiveRecord $repo): string
    {
        $result = $msg;
        if (YII_DEBUG) {
            $result .= ': ' . print_r($repo->errors, true);
        }

        return $result;
    }

    /**
     * @param int|null $time Unix timestamp (if empty, current timestamp is used)
     */
    protected static function getTimestamp(?int $time = null): ?UTCDateTime
    {
        return $time ? new UTCDateTime($time * 1000) : null;
    }
}
