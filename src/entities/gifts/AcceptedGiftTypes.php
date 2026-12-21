<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;

/**
 * This object describes the types of gifts that can be gifted to a user or a chat.
 *
 * @link https://core.telegram.org/bots/api#acceptedgifttypes
 *
 * @property-read bool $unlimitedGifts True, if unlimited regular gifts are accepted
 * @property-read bool $limitedGifts True, if limited regular gifts are accepted
 * @property-read bool $uniqueGifts True, if unique gifts or unique gift upgrades are accepted
 * @property-read bool $premiumSubscription True, if a Telegram Premium subscription is accepted
 */
class AcceptedGiftTypes extends Entity
{
    public function attributes(): array
    {
        return ['unlimitedGifts', 'limitedGifts', 'uniqueGifts', 'premiumSubscription'];
    }
}
