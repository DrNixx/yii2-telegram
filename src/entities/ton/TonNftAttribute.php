<?php

namespace onix\telegram\entities\ton;

use onix\telegram\entities\Entity;

/**
 * Describes an attribute of a TON NFT.
 *
 * @link https://core.telegram.org/bots/api#tonnftattribute
 *
 * @property-read string $traitType Trait type
 * @property-read string $value Value of the trait
 */
class TonNftAttribute extends Entity
{
    public function attributes(): array
    {
        return ['traitType', 'value'];
    }
}
