<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

/**
 * Describes a service message about the direct message price changed.
 *
 * @link https://core.telegram.org/bots/api#directmessagepricechanged
 *
 * @property-read bool $areDirectMessagesEnabled True, if direct messages are enabled for the channel chat
 * @property-read int|null $directMessageStarCount Optional. The new number of Telegram Stars that must be paid by
 * users to send direct messages to the channel
 */
class DirectMessagePriceChanged extends Entity
{
    public function attributes(): array
    {
        return ['areDirectMessagesEnabled', 'directMessageStarCount'];
    }
}
