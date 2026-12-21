<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

/**
 * Describes a service message about a change in the price of paid messages within a chat.
 *
 * @link https://core.telegram.org/bots/api#paidmessagepricechanged
 *
 * @property-read int $paidMessageStarCount The new number of Telegram Stars that must be paid by non-administrator
 * users of the chat for each message
 */
class PaidMessagePriceChanged extends Entity
{
    public function attributes(): array
    {
        return ['paidMessageStarCount'];
    }
}
