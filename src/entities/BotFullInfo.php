<?php

namespace onix\telegram\entities;

use yii\helpers\ArrayHelper;

/**
 * This object represents full information about the bot.
 *
 * @link https://core.telegram.org/bots/api#botfullinfo
 *
 * @property-read bool $canJoinGroups Optional. True, if the bot can be invited to groups
 * @property-read bool $canReadAllGroupMessages Optional. True, if privacy mode is disabled for the bot
 * @property-read bool $supportsInlineQueries Optional. True, if the bot supports inline queries
 * @property-read bool $supportsGuestQueries Optional. True, if the bot supports guest queries
 * @property-read bool $supportsJoinRequestQueries Optional. True, if the bot supports join request queries
 * @property-read string[]|null $activeUsernames Optional. List of the bot's active usernames
 * @property-read string|null $inlineQueryPlaceholder Optional. Text shown in the input placeholder for inline queries
 * @property-read bool|null $needsInlineQueryLocation Optional. True, if the bot needs the user's location for inline
 * queries
 * @property-read bool|null $hasTopicSidebar Optional. True, if the bot has a topic sidebar
 */
class BotFullInfo extends User
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ArrayHelper::merge(parent::attributes(), [
            'canJoinGroups',
            'canReadAllGroupMessages',
            'supportsInlineQueries',
            'supportsGuestQueries',
            'supportsJoinRequestQueries',
            'activeUsernames',
            'inlineQueryPlaceholder',
            'needsInlineQueryLocation',
            'hasTopicSidebar',
        ]);
    }
}
