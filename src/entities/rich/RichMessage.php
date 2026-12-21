<?php

namespace onix\telegram\entities\rich;

use onix\telegram\entities\Entity;

/**
 * Describes a rich message.
 *
 * @link https://core.telegram.org/bots/api#richmessage
 *
 * @property-read array<int, mixed> $blocks Blocks of the rich message
 * @property-read bool|null $isRtl Optional. True, if the message is written in right-to-left order
 */
class RichMessage extends Entity
{
    public function attributes(): array
    {
        return ['blocks', 'isRtl'];
    }
}
