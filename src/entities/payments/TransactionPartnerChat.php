<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Chat;
use onix\telegram\entities\gifts\Gift;

/**
 * Describes a transaction with a chat.
 *
 * @link https://core.telegram.org/bots/api#transactionpartnerchat
 *
 * @property-read string $type Type of the transaction partner, always "chat"
 * @property-read Chat $chat Information about the chat
 * @property-read Gift|null $gift Optional. The gift sent to the chat by the bot
 */
class TransactionPartnerChat extends TransactionPartner
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['type', 'chat', 'gift'];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'chat' => Chat::class,
            'gift' => Gift::class,
        ];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'chat';
        parent::__construct($config);
    }
}
