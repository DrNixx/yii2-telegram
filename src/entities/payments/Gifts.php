<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

/**
 * Class Gifts
 *
 * This object represents a list of gifts.
 *
 * @link https://core.telegram.org/bots/api#gifts
 *
 * @property-read Gift[] $gifts The list of gifts
 */
class Gifts extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['gifts'];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'gifts' => [Gift::class],
        ];
    }
}
