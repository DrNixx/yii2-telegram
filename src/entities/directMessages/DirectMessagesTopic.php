<?php

namespace onix\telegram\entities\directMessages;

use onix\telegram\entities\Entity;
use onix\telegram\entities\User;

/**
 * Describes a topic of a direct messages chat.
 *
 * @link https://core.telegram.org/bots/api#directmessagestopic
 *
 * @property-read int $id Unique identifier of the topic
 * @property-read User|null $user Optional. Information about the user that created the topic
 */
class DirectMessagesTopic extends Entity
{
    public function attributes(): array
    {
        return ['id', 'user'];
    }

    protected function subEntities(): array
    {
        return ['user' => User::class];
    }
}
