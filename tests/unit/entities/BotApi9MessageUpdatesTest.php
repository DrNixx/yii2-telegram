<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\chatMember\ChatMemberMember;
use onix\telegram\entities\chatMember\ChatMemberRestricted;
use onix\telegram\entities\InlineKeyboardButton;
use onix\telegram\entities\KeyboardButton;
use onix\telegram\entities\Message;

class BotApi9MessageUpdatesTest extends Unit
{
    public function testMessageServiceFields(): void
    {
        $message = new Message([
            'message_id' => 1,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'supergroup'],
            'sender_tag' => 'vip',
            'gift_upgrade_sent' => [
                'gift' => ['id' => 'g1', 'star_count' => 10, 'sticker' => ['file_id' => 'f', 'file_unique_id' => 'u']],
            ],
            'chat_owner_left' => ['new_owner' => ['id' => 5, 'first_name' => 'New']],
            'chat_owner_changed' => ['new_owner' => ['id' => 6, 'first_name' => 'Newer']],
        ]);

        self::assertSame('vip', $message->senderTag);
        self::assertSame('g1', $message->giftUpgradeSent->gift->id);
        self::assertSame(5, $message->chatOwnerLeft->newOwner->id);
        self::assertSame(6, $message->chatOwnerChanged->newOwner->id);
    }

    public function testKeyboardButtonStyleAndIcon(): void
    {
        $reply = new KeyboardButton([
            'text' => 'Go',
            'icon_custom_emoji_id' => '5368324170671202286',
            'style' => 'primary',
        ]);
        self::assertSame('5368324170671202286', $reply->iconCustomEmojiId);
        self::assertSame('primary', $reply->style);

        $inline = new InlineKeyboardButton([
            'text' => 'Open',
            'url' => 'https://example.com',
            'icon_custom_emoji_id' => '5368324170671202286',
            'style' => 'danger',
        ]);
        self::assertSame('danger', $inline->style);
        self::assertSame('5368324170671202286', $inline->iconCustomEmojiId);
    }

    public function testChatMemberTagsAndRights(): void
    {
        $member = new ChatMemberMember([
            'status' => 'member',
            'user' => ['id' => 1, 'first_name' => 'A'],
            'tag' => 'vip',
        ]);
        self::assertSame('vip', $member->tag);

        $restricted = new ChatMemberRestricted([
            'status' => 'restricted',
            'user' => ['id' => 1, 'first_name' => 'A'],
            'tag' => 'vip',
            'can_edit_tag' => true,
            'can_manage_tags' => false,
        ]);
        self::assertTrue($restricted->canEditTag);
        self::assertFalse($restricted->canManageTags);
    }
}
