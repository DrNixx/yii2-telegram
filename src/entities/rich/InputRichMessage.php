<?php

namespace onix\telegram\entities\rich;

use onix\telegram\entities\Entity;

/**
 * Describes a rich message to be sent.
 *
 * @link https://core.telegram.org/bots/api#inputrichmessage
 *
 * @property-read InputMessageContent $content Content of the rich message
 * @property-read array<int, mixed>|null $blocks Optional. Blocks of the rich message
 */
class InputRichMessage extends Entity
{
    public function attributes(): array
    {
        return ['content', 'blocks'];
    }

    protected function subEntities(): array
    {
        return ['content' => InputMessageContentFactory::class];
    }
}
