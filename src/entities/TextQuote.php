<?php

namespace onix\telegram\entities;

use onix\telegram\entities\rich\RichTextFactory;

/**
 * Describes the quoted part of a message.
 *
 * @link https://core.telegram.org/bots/api#textquote
 *
 * @property-read string $text Text of the quoted part
 * @property-read MessageEntity[]|null $entities Optional. Special entities that appear in the quote
 * @property-read int|null $position Optional. Position of the quote in the original message
 * @property-read bool|null $isManual Optional. True, if the quote was chosen manually
 * @property-read \onix\telegram\entities\rich\RichText[]|null $richTexts Optional. Rich text of the quote
 */
class TextQuote extends Entity
{
    public function attributes(): array
    {
        return ['text', 'entities', 'position', 'isManual', 'richTexts'];
    }

    protected function subEntities(): array
    {
        return [
            'entities' => [MessageEntity::class],
            'richTexts' => [RichTextFactory::class],
        ];
    }
}
