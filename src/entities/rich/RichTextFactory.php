<?php

namespace onix\telegram\entities\rich;

use onix\telegram\entities\Entity;

class RichTextFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'plain' => RichTextPlain::class,
            'bold' => RichTextBold::class,
            'italic' => RichTextItalic::class,
            'underline' => RichTextUnderline::class,
            'strikethrough' => RichTextStrikethrough::class,
            'spoiler' => RichTextSpoiler::class,
            'code' => RichTextCode::class,
            'pre' => RichTextPre::class,
            'mention' => RichTextMention::class,
            'hashtag' => RichTextHashtag::class,
            'cashtag' => RichTextCashtag::class,
            'bot_command' => RichTextBotCommand::class,
            'url' => RichTextUrl::class,
            'email' => RichTextEmail::class,
            'phone_number' => RichTextPhoneNumber::class,
            'custom_emoji' => RichTextCustomEmoji::class,
            'date_time' => RichTextDateTime::class,
            'text_mention' => RichTextTextMention::class,
            'ton_address' => RichTextTonAddress::class,
            'sequence' => RichTextSequence::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends RichText {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
