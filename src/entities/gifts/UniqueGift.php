<?php

namespace onix\telegram\entities\gifts;

use onix\telegram\entities\Chat;
use onix\telegram\entities\Entity;

/**
 * This object describes a unique gift that was upgraded from a regular gift.
 *
 * @link https://core.telegram.org/bots/api#uniquegift
 *
 * @property-read string $giftId Identifier of the regular gift from which the gift was upgraded
 * @property-read string $baseName Human-readable name of the regular gift from which this unique gift was upgraded
 * @property-read string $name Unique name of the gift
 * @property-read int $number Unique number of the gift
 * @property-read UniqueGiftModel $model Model of the gift
 * @property-read UniqueGiftSymbol $symbol Symbol of the gift
 * @property-read UniqueGiftBackdrop $backdrop Backdrop of the gift
 * @property-read Chat|null $publisherChat Optional. The chat that published the gift
 */
class UniqueGift extends Entity
{
    public function attributes(): array
    {
        return ['giftId', 'baseName', 'name', 'number', 'model', 'symbol', 'backdrop', 'publisherChat'];
    }

    protected function subEntities(): array
    {
        return [
            'model' => UniqueGiftModel::class,
            'symbol' => UniqueGiftSymbol::class,
            'backdrop' => UniqueGiftBackdrop::class,
            'publisherChat' => Chat::class,
        ];
    }
}
