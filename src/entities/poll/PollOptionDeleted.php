<?php

namespace onix\telegram\entities\poll;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Message;

/**
 * Describes a service message about an option deleted from a poll.
 *
 * @link https://core.telegram.org/bots/api#polloptiondeleted
 *
 * @property-read Message|null $pollMessage Optional. Message containing the poll from which the option was deleted
 * @property-read string $optionPersistentId Unique identifier of the deleted option
 */
class PollOptionDeleted extends Entity
{
    public function attributes(): array
    {
        return ['pollMessage', 'optionPersistentId'];
    }

    protected function subEntities(): array
    {
        return ['pollMessage' => Message::class];
    }
}
