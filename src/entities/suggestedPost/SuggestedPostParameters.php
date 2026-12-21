<?php

namespace onix\telegram\entities\suggestedPost;

use onix\telegram\entities\Entity;

/**
 * Contains parameters of a post that is being suggested by the bot.
 *
 * @link https://core.telegram.org/bots/api#suggestedpostparameters
 *
 * @property-read SuggestedPostPrice|null $price Optional. Proposed price for the post
 * @property-read int|null $sendDate Optional. Proposed send date of the post
 */
class SuggestedPostParameters extends Entity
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
