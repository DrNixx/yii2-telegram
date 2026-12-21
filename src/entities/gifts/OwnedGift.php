<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Entity;

/**
 * This object describes a gift received and owned by a user or a chat. Currently, it can be one of:
 * - {@see OwnedGiftRegular OwnedGiftRegular}
 * - {@see OwnedGiftUnique OwnedGiftUnique}
 *
 * @link https://core.telegram.org/bots/api#ownedgift
 *
 * @property-read string $type Type of the gift, can be "regular" or "unique"
 */
abstract class OwnedGift extends Entity
{
}
