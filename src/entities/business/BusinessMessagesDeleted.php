<?php

namespace onix\telegram\entities\business;

use onix\telegram\entities\Chat;
use onix\telegram\entities\Entity;

/**
 * This object is received when messages are deleted from a connected business account.
 *
 * @link https://core.telegram.org/bots/api#businessmessagesdeleted
 *
 * @property-read string $businessConnectionId Unique identifier of the business connection
 * @property-read Chat $chat Information about a chat in the business account
 * @property-read int[] $messageIds The list of identifiers of deleted messages in the chat of the business account
 */
class BusinessMessagesDeleted extends Entity
{
    public function attributes(): array
    {
        return ['businessConnectionId', 'chat', 'messageIds'];
    }

    protected function subEntities(): array
    {
        return ['chat' => Chat::class];
    }
}
