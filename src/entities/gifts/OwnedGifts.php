<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;

/**
 * Contains a list of gifts received by a user or a chat.
 *
 * @link https://core.telegram.org/bots/api#ownedgifts
 *
 * @property-read int $totalCount The total number of gifts owned by the user or the chat
 * @property-read OwnedGift[] $gifts The list of gifts
 * @property-read string|null $nextOffset Optional. Offset for the next request
 */
class OwnedGifts extends Entity
{
    public function attributes(): array
    {
        return ['totalCount', 'gifts', 'nextOffset'];
    }

    protected function subEntities(): array
    {
        return ['gifts' => [OwnedGiftFactory::class]];
    }
}
