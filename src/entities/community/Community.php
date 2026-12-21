<?php

namespace onix\telegram\entities\community;

use onix\telegram\entities\Chat;
use onix\telegram\entities\Entity;

/**
 * Describes a community.
 *
 * @link https://core.telegram.org/bots/api#community
 *
 * @property-read int $id Unique identifier of the community
 * @property-read string $title Title of the community
 * @property-read Chat|null $chat Optional. Chat representing the community
 */
class Community extends Entity
{
    public function attributes(): array
    {
        return ['id', 'title', 'chat'];
    }

    protected function subEntities(): array
    {
        return ['chat' => Chat::class];
    }
}
