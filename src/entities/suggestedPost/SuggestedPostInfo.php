<?php

namespace onix\telegram\entities\suggestedPost;

use onix\telegram\entities\Entity;

/**
 * Contains information about a suggested post.
 *
 * @link https://core.telegram.org/bots/api#suggestedpostinfo
 *
 * @property-read SuggestedPostPrice|null $price Optional. Proposed price for the post
 * @property-read int|null $sendDate Optional. Proposed send date of the post
 * @property-read string|null $state Optional. State of the suggested post. Currently, it can be "pending",
 * "approved", "declined"
 */
class SuggestedPostInfo extends Entity
{
    public function attributes(): array
    {
        return ['price', 'sendDate', 'state'];
    }

    protected function subEntities(): array
    {
        return ['price' => SuggestedPostPrice::class];
    }
}
