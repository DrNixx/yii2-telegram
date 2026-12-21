<?php

namespace onix\telegram\entities\suggestedPost;

use onix\telegram\entities\Entity;

/**
 * Describes the price of a suggested post.
 *
 * @link https://core.telegram.org/bots/api#suggestedpostprice
 *
 * @property-read string $currency Currency in which the post will be paid
 * @property-read int $amount The price of the post
 */
class SuggestedPostPrice extends Entity
{
    public function attributes(): array
    {
        return ['currency', 'amount'];
    }
}
