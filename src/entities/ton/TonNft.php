<?php

namespace onix\telegram\entities\ton;

use onix\telegram\entities\Entity;

/**
 * Describes a TON NFT.
 *
 * @link https://core.telegram.org/bots/api#tonnft
 *
 * @property-read string $address TON address of the NFT
 * @property-read string|null $name Optional. Name of the NFT
 * @property-read string|null $collectionName Optional. Name of the collection
 * @property-read TonNftAttribute[]|null $attributes Optional. Attributes of the NFT
 */
class TonNft extends Entity
{
    public function attributes(): array
    {
        return ['address', 'name', 'collectionName', 'attributes'];
    }

    protected function subEntities(): array
    {
        return ['attributes' => [TonNftAttribute::class]];
    }
}
