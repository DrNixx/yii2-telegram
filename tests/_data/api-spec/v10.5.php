<?php

$v10 = require __DIR__ . '/v10.php';

return [
    'version' => '10.5',
    'completed' => false,
    'actions' => array_merge($v10['actions'], ['setMySettings']),
    'entities' => [
        'onix\telegram\entities\BotFullInfo',
    ],
    'updates' => [],
];
