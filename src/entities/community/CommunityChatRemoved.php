<?php

namespace onix\telegram\entities\community;

use onix\telegram\entities\Chat;
use onix\telegram\entities\Entity;

/**
 * Describes a service message about a chat removed from a community.
 *
 * @link https://core.telegram.org/bots/api#communitychatremoved
 *
 * @property-read Community $community The community
 * @property-read Chat $chat The chat that was removed
 */
class CommunityChatRemoved extends Entity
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
