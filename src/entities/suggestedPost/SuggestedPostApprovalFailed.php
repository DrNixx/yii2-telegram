<?php

namespace onix\telegram\entities\suggestedPost;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Message;

/**
 * Describes a service message about the failed approval of a suggested post.
 *
 * @link https://core.telegram.org/bots/api#suggestedpostapprovalfailed
 *
 * @property-read SuggestedPostPrice $price Expected price of the post
 * @property-read Message|null $suggestedPostMessage Optional. Message containing the suggested post whose approval
 * has failed
 */
class SuggestedPostApprovalFailed extends Entity
{
    public function attributes(): array
    {
        return ['price', 'suggestedPostMessage'];
    }

    protected function subEntities(): array
    {
        return [
            'price' => SuggestedPostPrice::class,
            'suggestedPostMessage' => Message::class,
        ];
    }
}
