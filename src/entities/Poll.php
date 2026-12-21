<?php

namespace onix\telegram\entities;

use onix\telegram\entities\poll\PollMedia;

/**
 * Class Poll
 *
 * This entity contains information about a poll.
 *
 * @link https://core.telegram.org/bots/api#poll
 *
 * @property-read string $id Unique poll identifier
 * @property-read string $question Poll question, 1-255 characters
 * @property-read PollOption[] $options List of poll options
 * @property-read int $totalVoterCount Total number of users that voted in the poll
 * @property-read bool $isClosed True, if the poll is closed
 * @property-read bool $isAnonymous True, if the poll is anonymous
 * @property-read string $type Poll type, currently can be "regular" or "quiz"
 * @property-read bool $allowsMultipleAnswers True, if the poll allows multiple answers
 * @property-read int[] $correctOptionIds Optional. 0-based identifiers of the correct answer options
 * @property-read bool $allowsRevoting Optional. True, if the poll allows revoting
 * @property-read bool $shuffleOptions Optional. True, if the poll options are shuffled
 * @property-read bool $allowAddingOptions Optional. True, if the poll allows adding options
 * @property-read bool $hideResultsUntilCloses Optional. True, if the poll results are hidden until it closes
 * @property-read string $description Optional. Description of the poll
 * @property-read MessageEntity[] $descriptionEntities Optional. Special entities that appear in the description
 * @property-read PollMedia $questionMedia Optional. Media attached to the poll question
 *
 * @property-read string $explanation Optional. Text that is shown when a user chooses an incorrect answer or taps on
 * the lamp icon in a quiz-style poll, 0-200 characters
 *
 * @property-read MessageEntity[] $explanationEntities Optional. Special entities like usernames, URLs, bot commands,
 * etc. that appear in the explanation
 *
 * @property-read int $openPeriod Optional. Amount of time in seconds the poll will be active after creation
 * @property-read int $closeDate Optional. Point in time (Unix timestamp) when the poll will be automatically closed
 */
class Poll extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return [
            'id',
            'question',
            'options',
            'totalVoterCount',
            'isClosed',
            'isAnonymous',
            'type',
            'allowsMultipleAnswers',
            'correctOptionIds',
            'allowsRevoting',
            'shuffleOptions',
            'allowAddingOptions',
            'hideResultsUntilCloses',
            'description',
            'descriptionEntities',
            'explanation',
            'explanationEntities',
            'openPeriod',
            'closeDate',
            'questionMedia'
        ];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'options' => [PollOption::class],
            'explanationEntities' => [MessageEntity::class],
            'descriptionEntities' => [MessageEntity::class],
            'questionMedia' => PollMedia::class,
        ];
    }
}
