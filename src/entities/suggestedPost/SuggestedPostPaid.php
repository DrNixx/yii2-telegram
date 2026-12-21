<?php

namespace onix\telegram\entities\suggestedPost;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Message;

/**
 * Describes a service message about the payment for a suggested post.
 *
 * @link https://core.telegram.org/bots/api#suggestedpostpaid
 *
 * @property-read string $currency Currency in which the post was paid
 * @property-read int $amount The amount paid for the post
 * @property-read Message|null $suggestedPostMessage Optional. Message containing the suggested post
 */
class SuggestedPostPaid extends Entity
{
    public function attributes(): array
    {
        return ['currency', 'amount', 'suggestedPostMessage'];
    }

    protected function subEntities(): array
    {
        return ['suggestedPostMessage' => Message::class];
    }
}
