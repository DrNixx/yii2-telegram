<?php

namespace onix\telegram\entities\suggestedPost;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Message;

/**
 * Describes a service message about a refund for a suggested post.
 *
 * @link https://core.telegram.org/bots/api#suggestedpostrefunded
 *
 * @property-read string $reason Reason for the refund. Currently, it can be "post_deleted", "payment_refunded",
 * "refund_requested"
 * @property-read Message|null $suggestedPostMessage Optional. Message containing the suggested post
 */
class SuggestedPostRefunded extends Entity
{
    public function attributes(): array
    {
        return ['reason', 'suggestedPostMessage'];
    }

    protected function subEntities(): array
    {
        return ['suggestedPostMessage' => Message::class];
    }
}
