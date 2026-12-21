<?php

$v7 = require __DIR__ . '/v7.0.php';

$actions = array_merge($v7['actions'], [
    'editUserStarSubscription',
    'setUserEmojiStatus',
    'savePreparedInlineMessage',
    'getAvailableGifts',
    'sendGift',
    'verifyUser',
    'verifyChat',
    'removeUserVerification',
    'removeChatVerification',
]);

return [
    'version' => '8.0-8.3',
    'completed' => false,
    'actions' => $actions,
    'entities' => [
        'onix\telegram\entities\payments\Gift',
        'onix\telegram\entities\payments\Gifts',
        'onix\telegram\entities\PreparedInlineMessage',
        'onix\telegram\entities\payments\StarAmount',
        'onix\telegram\entities\payments\StarTransaction',
        'onix\telegram\entities\payments\TransactionPartner',
        'onix\telegram\entities\payments\TransactionPartnerUser',
        'onix\telegram\entities\payments\TransactionPartnerAffiliateProgram',
        'onix\telegram\entities\payments\TransactionPartnerChat',
        'onix\telegram\entities\payments\AffiliateInfo',
    ],
    'updates' => [],
];
