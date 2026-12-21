<?php

namespace onix\telegram\entities\business;

use onix\telegram\entities\Entity;

/**
 * Represents the rights of a business bot.
 *
 * @link https://core.telegram.org/bots/api#businessbotrights
 *
 * @property-read bool|null $canReply Optional. True, if the bot can send and edit messages in the private chats
 * that had incoming messages in the last 24 hours
 * @property-read bool|null $canReadMessages Optional. True, if the bot can mark incoming private messages as read
 * @property-read bool|null $canDeleteSentMessages Optional. True, if the bot can delete messages sent by the bot
 * @property-read bool|null $canDeleteAllMessages Optional. True, if the bot can delete all private messages in managed
 * chats
 * @property-read bool|null $canEditName Optional. True, if the bot can edit the name of the business account
 * @property-read bool|null $canEditBio Optional. True, if the bot can edit the bio of the business account
 * @property-read bool|null $canEditProfilePhoto Optional. True, if the bot can edit the profile photo of the business
 * account
 * @property-read bool|null $canEditUsername Optional. True, if the bot can edit the username of the business account
 * @property-read bool|null $canChangeGiftSettings Optional. True, if the bot can change the privacy settings for gifts
 * @property-read bool|null $canViewGiftsAndStars Optional. True, if the bot can view gifts and the amount of Telegram
 * Stars owned by the business account
 * @property-read bool|null $canConvertGiftsToStars Optional. True, if the bot can convert regular gifts owned by the
 * business account to Telegram Stars
 * @property-read bool|null $canTransferStars Optional. True, if the bot can transfer Telegram Stars received by the
 * business account to its own account, or use them to upgrade and send gifts to users
 * @property-read bool|null $canManageStories Optional. True, if the bot can post, edit and delete stories on behalf
 * of the business account
 */
class BusinessBotRights extends Entity
{
    public function attributes(): array
    {
        return [
            'canReply',
            'canReadMessages',
            'canDeleteSentMessages',
            'canDeleteAllMessages',
            'canEditName',
            'canEditBio',
            'canEditProfilePhoto',
            'canEditUsername',
            'canChangeGiftSettings',
            'canViewGiftsAndStars',
            'canConvertGiftsToStars',
            'canTransferStars',
            'canManageStories',
        ];
    }
}
