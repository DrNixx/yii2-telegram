<?php

namespace onix\telegram\entities;

use onix\telegram\entities\poll\PollMedia;

/**
 * Class PollOption
 *
 * This entity contains information about one answer option in a poll.
 *
 * @link https://core.telegram.org/bots/api#polloption
 *
 * @property-read string $text Option text, 1-100 characters
 * @property-read int $voterCount Number of users that voted for this option
 * @property-read MessageEntity[]|null $textEntities Optional. Special entities that appear in the option text
 * @property-read PollMedia|null $media Optional. Media attached to the poll option
 */
class PollOption extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['text', 'voterCount', 'textEntities', 'media'];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return ['textEntities' => [MessageEntity::class], 'media' => PollMedia::class];
    }
}
