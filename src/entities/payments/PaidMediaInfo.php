<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

/**
 * Describes the paid media added to a message.
 *
 * @link https://core.telegram.org/bots/api#paidmediainfo
 *
 * @property-read int $starCount The number of Telegram Stars that must be paid to buy access to the media
 * @property-read PaidMedia[] $paidMedia Information about the paid media
 */
class PaidMediaInfo extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['starCount', 'paidMedia'];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'paidMedia' => [PaidMediaFactory::class],
        ];
    }
}
