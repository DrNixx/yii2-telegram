<?php

namespace onix\telegram\entities\rich;

use onix\telegram\entities\Entity;
use onix\telegram\entities\MessageEntity;

/**
 * This object describes a rich text node. Currently, it can be one of the RichText* types.
 *
 * @link https://core.telegram.org/bots/api#richtext
 *
 * @property-read string $type Type of the rich text node
 * @property-read string $text Text of the node
 * @property-read MessageEntity[] $entities Special entities that appear in the text
 * @property-read int $offset Offset of the entity
 * @property-read int $length Length of the entity
 * @property-read string $url URL of the entity
 * @property-read int $userId User identifier
 * @property-read string $customEmojiId Custom emoji identifier
 * @property-read int $unixTime Unix time
 * @property-read string $dateTimeFormat Format of the date and time
 * @property-read string $unixTimeFormat Format of the unix time
 * @property-read string $expandedText Expanded text
 * @property-read string $tonAddress TON address
 * @property-read string $walletAddress Wallet address
 * @property-read string $bankCardNumber Bank card number
 * @property-read RichText[] $children Child rich text nodes
 * @property-read RichText[] $items Items of the node
 */
abstract class RichText extends Entity
{
    public function attributes(): array
    {
        return [
            'type',
            'text',
            'entities',
            'offset',
            'length',
            'url',
            'userId',
            'customEmojiId',
            'unixTime',
            'dateTimeFormat',
            'unixTimeFormat',
            'expandedText',
            'tonAddress',
            'walletAddress',
            'bankCardNumber',
            'children',
            'items',
        ];
    }

    protected function subEntities(): array
    {
        return [
            'entities' => [MessageEntity::class],
            'children' => [RichTextFactory::class],
            'items' => [RichTextFactory::class],
        ];
    }
}
