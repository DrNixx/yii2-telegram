<?php

namespace onix\telegram\entities\ton;

use onix\telegram\entities\Entity;

/**
 * Describes a TON wallet card.
 *
 * @link https://core.telegram.org/bots/api#tonwalletcard
 *
 * @property-read string $address TON address
 * @property-read string|null $name Optional. Name of the wallet
 * @property-read bool|null $isTreasury Optional. True, if the wallet is a treasury wallet
 */
class TonWalletCard extends Entity
{
    public function attributes(): array
    {
        return ['address', 'name', 'isTreasury'];
    }
}
