<?php

namespace onix\telegram\entities\poll;

use onix\telegram\entities\Entity;
use onix\telegram\entities\Message;
use onix\telegram\entities\PollOption;

/**
 * Describes a service message about an option added to a poll.
 *
 * @link https://core.telegram.org/bots/api#polloptionadded
 *
 * @property-read Message|null $pollMessage Optional. Message containing the poll to which the option was added
 * @property-read string $optionPersistentId Unique identifier of the added option
 * @property-read PollOption $option Information about the added option
 */
class PollOptionAdded extends Entity
{
    public function attributes(): array
    {
        return ['pollMessage', 'optionPersistentId', 'option'];
    }

    protected function subEntities(): array
    {
        return [
            'pollMessage' => Message::class,
            'option' => PollOption::class,
        ];
    }
}
