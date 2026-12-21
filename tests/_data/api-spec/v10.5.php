<?php

$v10 = require __DIR__ . '/v10.php';

return [
    'version' => '10.5',
    'completed' => true,
    'actions' => array_merge($v10['actions'], ['setMySettings']),
    'entities' => [
        'onix\telegram\entities\BotFullInfo',
    ],
    'updates' => [],
];
