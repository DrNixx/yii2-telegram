<?php

namespace onix\telegram\entities\rich;

use onix\telegram\entities\Entity;
use onix\telegram\entities\MessageEntity;

/**
 * This object describes a block of a rich message. Currently, it can be one of the RichBlock* types.
 *
 * @link https://core.telegram.org/bots/api#richblock
 *
 * @property-read string $type Type of the block
 * @property-read RichText $text Block text
 * @property-read MessageEntity[] $entities Special entities that appear in the text
 * @property-read MessageEntity[] $captionEntities Special entities that appear in the caption
 * @property-read string $caption Caption of the block media
 * @property-read int $level Level of the heading
 * @property-read bool $isExpanded True, if the block is expanded
 * @property-read RichBlock[] $blocks Child blocks
 * @property-read array<int, mixed> $items Items of the block
 * @property-read array<int, mixed> $rows Rows of the table
 * @property-read array<int, mixed> $columns Columns of the table
 * @property-read array<int, mixed> $cells Cells of the table
 * @property-read string $url URL of the block
 * @property-read bool $isCompact True, if the table is compact
 * @property-read mixed $photo Photo of the block
 * @property-read mixed $video Video of the block
 * @property-read mixed $animation Animation of the block
 * @property-read mixed $audio Audio of the block
 * @property-read mixed $document Document of the block
 * @property-read mixed $sticker Sticker of the block
 * @property-read mixed $location Location of the block
 * @property-read mixed $livePhoto Live photo of the block
 * @property-read mixed $media Media of the block
 * @property-read mixed $button Button of the block
 * @property-read array<int, mixed> $buttons Buttons of the block
 * @property-read mixed $value Value of the block
 */
abstract class RichBlock extends Entity
{
    public function attributes(): array
    {
        return [
            'type',
            'text',
            'entities',
            'caption',
            'captionEntities',
            'level',
            'isExpanded',
            'blocks',
            'items',
            'rows',
            'columns',
            'cells',
            'url',
            'isCompact',
            'photo',
            'video',
            'animation',
            'audio',
            'document',
            'sticker',
            'location',
            'livePhoto',
            'media',
            'button',
            'buttons',
            'value',
            'isOrdered',
            'startNumber',
            'language',
            'code',
            'name',
            'title',
            'address',
            'latitude',
            'longitude',
            'walletAddress',
            'tonNft',
            'tonWalletTransfer',
            'tonWalletCard',
        ];
    }

    protected function subEntities(): array
    {
        return [
            'text' => RichTextFactory::class,
            'entities' => [MessageEntity::class],
            'captionEntities' => [MessageEntity::class],
            'blocks' => [RichBlockFactory::class],
        ];
    }
}
