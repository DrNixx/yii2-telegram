<?php

namespace onix\telegram\entities\ton;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Sticker;

/**
 * Describes a TON wallet card sticker.
 *
 * @link https://core.telegram.org/bots/api#tonwalletcardsticker
 *
 * @property-read TonWalletCard $walletCard The wallet card
 * @property-read Sticker $sticker The sticker
 */
class TonWalletCardSticker extends Entity
{
    public function attributes(): array
    {
        return ['walletCard', 'sticker'];
    }

    protected function subEntities(): array
    {
        return [
            'walletCard' => TonWalletCard::class,
            'sticker' => Sticker::class,
        ];
    }
}
