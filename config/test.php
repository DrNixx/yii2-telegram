<?php

$params = require __DIR__ . '/params.php';

Yii::setAlias('@tests', dirname(__DIR__) . '/tests');
Yii::setAlias('@onix/telegram/tests', dirname(__DIR__) . '/tests');
Yii::setAlias('@onix/telegram', dirname(__DIR__) . '/src');

$mongoDsn = (string) (getenv('MONGO_DSN') ?: '');
if ($mongoDsn === '') {
    $mongoHost = (string) (getenv('MONGO_HOST') ?: 'MongoDB-7.0');
    $mongoPort = (string) (getenv('MONGO_PORT') ?: '27017');
    $mongoDatabase = (string) (getenv('MONGO_TEST_DATABASE') ?: (getenv('MONGO_DATABASE') ?: 'telegram_test'));
    $mongoParams = (string) (getenv('MONGO_PARAMS') ?: '');
    $mongoDsn = sprintf('mongodb://%s:%s/%s%s', $mongoHost, $mongoPort, $mongoDatabase, $mongoParams);
}

/**
 * Application configuration shared by all test types
 */
return [
    'id' => 'yii2-telegram-tests',
    'basePath' => dirname(__DIR__),
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'language' => 'en-US',
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'sqlite::memory:',
            'username' => 'test',
            'password' => 'test',
            'charset' => 'utf8',
        ],

        'mongodb' => [
            'class' => '\yii\mongodb\Connection',
            'dsn' => $mongoDsn,
            'enableLogging' => false,
        ],

        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],

        'i18n' => [
            'translations' => [
                '*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                ],
            ],
        ],

        'tgRequest' => [
            'class' => \onix\telegram\Request::class,
            'client' => new \yii\httpclient\Client([
                'transport' => new \onix\telegram\tests\support\FakeTransport(),
            ]),
        ],

        'telegram' => [
            'class' => 'onix\telegram\Telegram',
            'api_key' => '123456:ABC-DEF1234ghIkl-zyx57W2v1u123ew11',
            'bot_username' => 'testbot'
        ],
    ],
    'params' => $params,
];
