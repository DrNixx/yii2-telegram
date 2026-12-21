<?php

namespace onix\telegram\entities\suggestedPost;

use onix\telegram\entities\Entity;

/**
 * Describes a service message about the approval of a suggested post.
 *
 * @link https://core.telegram.org/bots/api#suggestedpostapproved
 *
 * @property-read SuggestedPostPrice|null $price Optional. The price of the post
 * @property-read int $sendDate Point in time when the post will be published
 */
class SuggestedPostApproved extends Entity
{
    public function attributes(): array
    {
        return ['price', 'sendDate'];
    }

    protected function subEntities(): array
    {
        return ['price' => SuggestedPostPrice::class];
    }
}
