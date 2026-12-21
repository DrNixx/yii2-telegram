<?php

namespace onix\telegram\entities;

use onix\telegram\entities\gifts\AcceptedGiftTypes;
use yii\helpers\ArrayHelper;

/**
 * This object contains full information about a chat.
 *
 * @link https://core.telegram.org/bots/api#chatfullinfo
 *
 * @property-read int $accentColorId Identifier of the accent color for the chat name and backgrounds
 * @property-read string $backgroundCustomEmojiId Optional. Custom emoji identifier of the chat background
 * @property-read int $profileAccentColorId Identifier of a accent color for user/chat profile
 * @property-read string $profileBackgroundCustomEmojiId Optional. Custom emoji identifier of the profile background
 * @property-read string $profileBio Optional. Bio of the other party in a private chat
 * @property-read int $maxReactionCount The maximum number of reactions that can be set on a message in the chat
 * @property-read AcceptedGiftTypes $acceptedGiftTypes Information about types of gifts that are accepted by the chat
 * or by the corresponding user
 */
class ChatFullInfo extends Chat
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ArrayHelper::merge(parent::attributes(), [
            'accentColorId',
            'backgroundCustomEmojiId',
            'profileAccentColorId',
            'profileBackgroundCustomEmojiId',
            'profileBio',
            'maxReactionCount',
            'acceptedGiftTypes',
        ]);
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return ArrayHelper::merge(parent::subEntities(), [
            'acceptedGiftTypes' => AcceptedGiftTypes::class,
        ]);
    }
}
