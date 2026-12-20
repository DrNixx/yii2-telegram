<?php

declare(strict_types=1);

return [
    'behaviors' => [
    ],
    'components' => [
        'db' => [
            'class' => \yii\db\Connection::class,
        ],
        'mongodb' => [
            'class' => \yii\mongodb\Connection::class,
        ],
    ],
];
