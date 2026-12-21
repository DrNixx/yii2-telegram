<?php

namespace onix\telegram\entities\suggestedPost;

use onix\telegram\entities\Entity;

/**
 * Describes a service message about the rejection of a suggested post.
 *
 * @link https://core.telegram.org/bots/api#suggestedpostdeclined
 *
 * @property-read string|null $comment Optional. Comment with which the post was declined
 */
class SuggestedPostDeclined extends Entity
{
    public function attributes(): array
    {
        return ['comment'];
    }
}
