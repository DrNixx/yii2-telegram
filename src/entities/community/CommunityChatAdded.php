<?php

namespace onix\telegram\entities\community;

use onix\telegram\entities\Chat;
use onix\telegram\entities\Entity;

/**
 * Describes a service message about a chat added to a community.
 *
 * @link https://core.telegram.org/bots/api#communitychatadded
 *
 * @property-read Community $community The community
 * @property-read Chat $chat The chat that was added
 */
class CommunityChatAdded extends Entity
{
    public function attributes(): array
    {
        return ['community', 'chat'];
    }

    protected function subEntities(): array
    {
        return [
            'community' => Community::class,
            'chat' => Chat::class,
        ];
    }
}
