<?php

namespace onix\telegram\entities\rich;

use onix\telegram\entities\Entity;

/**
 * This object describes the content of a rich message to be sent. Currently, it can be one of:
 * - {@see InputMessageContentText InputMessageContentText}
 * - {@see InputMessageContentBlocks InputMessageContentBlocks}
 *
 * @link https://core.telegram.org/bots/api#inputmessagecontent
 *
 * @property-read string $type Type of the content
 */
abstract class InputMessageContent extends Entity
{
    public function attributes(): array
    {
        return ['type', 'text', 'entities', 'blocks', 'url'];
    }
}
