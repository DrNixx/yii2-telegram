<?php

namespace onix\telegram\entities;

use onix\telegram\entities\rich\RichTextFactory;

/**
 * Describes reply parameters for the message that is being sent.
 *
 * @link https://core.telegram.org/bots/api#replyparameters
 *
 * @property-read int $messageId Identifier of the message that will be replied to in the current chat
 * @property-read int|string|null $chatId Optional. If the message to be replied to is from a different chat
 * @property-read bool|null $allowSendingWithoutReply Optional. Pass True if the message should be sent even if the
 * specified message to be replied to is not found
 * @property-read string|null $quote Optional. Quoted part of the message to be replied to
 * @property-read string|null $quoteParseMode Optional. Mode for parsing entities in the quote
 * @property-read MessageEntity[]|null $quoteEntities Optional. A JSON-serialized list of special entities that appear
 * in the quote
 * @property-read int|null $quotePosition Optional. Position of the quote in the original message in UTF-16 code
 * units
 * @property-read int|null $checklistTaskId Optional. Identifier of the specific checklist task to be replied to
 * @property-read int|null $pollOptionId Optional. Identifier of the poll option to be replied to
 * @property-read string|null $ephemeralMessageId Optional. Identifier of the ephemeral message to be replied to
 * @property-read \onix\telegram\entities\rich\RichText[]|null $quoteRichTexts Optional. Rich text of the quoted part
 * of the message to be replied to
 */
class ReplyParameters extends Entity
{
    public function attributes(): array
    {
        return [
            'messageId',
            'chatId',
            'allowSendingWithoutReply',
            'quote',
            'quoteParseMode',
            'quoteEntities',
            'quotePosition',
            'checklistTaskId',
            'pollOptionId',
            'ephemeralMessageId',
            'quoteRichTexts',
        ];
    }

    protected function subEntities(): array
    {
        return [
            'quoteEntities' => [MessageEntity::class],
            'quoteRichTexts' => [RichTextFactory::class],
        ];
    }
}
