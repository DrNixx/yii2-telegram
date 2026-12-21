<?php

namespace onix\telegram\entities\rich;

use onix\telegram\entities\Entity;

class RichBlockFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'paragraph' => RichBlockParagraph::class,
            'heading' => RichBlockHeading::class,
            'section' => RichBlockSection::class,
            'list' => RichBlockList::class,
            'table' => RichBlockTable::class,
            'block_quotation' => RichBlockQuotation::class,
            'expandable_block_quotation' => RichBlockExpandableBlockQuotation::class,
            'document' => RichBlockDocument::class,
            'photo' => RichBlockPhoto::class,
            'video' => RichBlockVideo::class,
            'animation' => RichBlockAnimation::class,
            'audio' => RichBlockAudio::class,
            'sticker' => RichBlockSticker::class,
            'location' => RichBlockLocation::class,
            'venue' => RichBlockVenue::class,
            'contact' => RichBlockContact::class,
            'live_photo' => RichBlockLivePhoto::class,
            'ton_wallet_card' => RichBlockTonWalletCard::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends RichBlock {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
