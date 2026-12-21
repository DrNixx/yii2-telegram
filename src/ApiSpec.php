<?php

namespace onix\telegram;

/**
 * Telegram Bot API specification: available actions and their metadata.
 */
final class ApiSpec
{
    /** @var string[] */
    public const ACTIONS = [
        'getUpdates',
    'setWebhook',
    'deleteWebhook',
    'getWebhookInfo',
    'getMe',
    'sendMessage',
    'forwardMessage',
    'sendPhoto',
    'sendAudio',
    'sendDocument',
    'sendSticker',
    'sendVideo',
    'sendLivePhoto',
    'sendAnimation',
    'sendVoice',
    'sendVideoNote',
    'sendMediaGroup',
    'sendLocation',
    'editMessageLiveLocation',
    'stopMessageLiveLocation',
    'sendVenue',
    'sendContact',
    'sendPoll',
    'sendDice',
    'sendChatAction',
    'getUserProfilePhotos',
    'getFile',
    'banChatMember',
    'unbanChatMember',
    'restrictChatMember',
    'promoteChatMember',
    'banChatSenderChat',
    'unbanChatSenderChat',
    'setChatAdministratorCustomTitle',
    'setChatPermissions',
    'exportChatInviteLink',
    'createChatInviteLink',
    'editChatInviteLink',
    'revokeChatInviteLink',
    'approveChatJoinRequest',
    'declineChatJoinRequest',
    'setChatPhoto',
    'deleteChatPhoto',
    'setChatTitle',
    'setChatDescription',
    'pinChatMessage',
    'unpinChatMessage',
    'leaveChat',
    'getChat',
    'getChatAdministrators',
    'getChatMemberCount',
    'getChatMember',
    'setChatStickerSet',
    'deleteChatStickerSet',
    'answerCallbackQuery',
    'answerInlineQuery',
    'setMyCommands',
    'getMyCommands',
    'deleteMyCommands',
    'editMessageText',
    'editMessageCaption',
    'editMessageMedia',
    'editMessageReplyMarkup',
    'stopPoll',
    'deleteMessage',
    'getStickerSet',
    'uploadStickerFile',
    'createNewStickerSet',
    'addStickerToSet',
    'setStickerPositionInSet',
    'deleteStickerFromSet',
    'setStickerSetThumb',
    'sendInvoice',
    'answerShippingQuery',
    'answerPreCheckoutQuery',
    'setPassportDataErrors',
    'sendGame',
    'setGameScore',
    'getGameHighScores',
        'getStarTransactions',
        'sendPaidMedia',
        'createInvoiceLink',
        'editUserStarSubscription',
        'setUserEmojiStatus',
        'savePreparedInlineMessage',
        'getAvailableGifts',
        'getUserGifts',
        'getChatGifts',
        'sendGift',
        'verifyUser',
        'verifyChat',
        'removeUserVerification',
        'removeChatVerification',
        'sendChecklist',
        'editMessageChecklist',
        'getMyStarBalance',
        'approveSuggestedPost',
        'declineSuggestedPost',
        'postStory',
        'editStory',
        'deleteStory',
        'repostStory',
        'sendMessageDraft',
        'setMyProfilePhoto',
        'removeMyProfilePhoto',
        'getUserProfileAudios',
        'setChatMemberTag',
        'getBusinessConnection',
        'readBusinessMessage',
        'deleteBusinessMessages',
        'setBusinessAccountName',
        'setBusinessAccountUsername',
        'setBusinessAccountBio',
        'setBusinessAccountProfilePhoto',
        'removeBusinessAccountProfilePhoto',
        'setBusinessAccountGiftSettings',
        'getBusinessAccountStarBalance',
        'transferBusinessAccountStars',
        'getBusinessAccountGifts',
        'convertGiftToStars',
        'upgradeGift',
        'transferGift',
        'giftPremiumSubscription',
        'getUniqueGift',
        'deleteBusinessAccountGift',
        'getManagedBotToken',
        'replaceManagedBotToken',
        'savePreparedKeyboardButton',
        'answerGuestQuery',
        'deleteAllMessageReactions',
        'deleteMessageReaction',
        'getManagedBotAccessSettings',
        'setManagedBotAccessSettings',
        'getUserPersonalChatMessages',
        'sendRichMessage',
        'sendRichMessageDraft',
        'answerChatJoinRequestQuery',
        'sendChatJoinRequestWebApp',
        'editEphemeralMessageText',
        'editEphemeralMessageMedia',
        'editEphemeralMessageCaption',
        'editEphemeralMessageReplyMarkup',
        'deleteEphemeralMessage',
        'sendWidget',
        'sendSharedWidget',
        'answerWidgetQuery',
        'editMessageWidgetData',
        'editSharedWidgetData',
        'getChatShareThemeBackdrops',
        'setMySettings',
    ];

    /** @var string[] */
    public const ACTIONS_NEED_DUMMY_PARAM = [
        'deleteWebhook',
    'getWebhookInfo',
    'getMe',
    'getMyCommands',
        'getStarTransactions',
        'getAvailableGifts',
        'getMyStarBalance',
    ];

    /** @var array<string, string[]> */
    public const INPUT_FILE_FIELDS = [
        'setWebhook' => ['certificate'],
    'sendPhoto' => ['photo'],
    'sendAudio' => ['audio', 'thumb'],
    'sendDocument' => ['document', 'thumb'],
    'sendVideo' => ['video', 'thumb'],
    'sendAnimation' => ['animation', 'thumb'],
    'sendVoice' => ['voice', 'thumb'],
    'sendVideoNote' => ['video_note', 'thumb'],
    'setChatPhoto' => ['photo'],
    'sendSticker' => ['sticker'],
    'uploadStickerFile' => ['png_sticker'],
    'createNewStickerSet' => ['png_sticker', 'tgs_sticker'],
    'addStickerToSet' => ['png_sticker', 'tgs_sticker'],
    'setStickerSetThumb' => ['thumb'],
        'setMyProfilePhoto' => ['photo'],
        'setBusinessAccountProfilePhoto' => ['photo'],
    ];

    /** @var string[] */
    public const LIMITED_METHODS = [
        'sendMessage',
        'forwardMessage',
        'sendPhoto',
        'sendAudio',
        'sendDocument',
        'sendSticker',
        'sendVideo',
        'sendLivePhoto',
        'sendAnimation',
        'sendVoice',
        'sendVideoNote',
        'sendMediaGroup',
        'sendLocation',
        'editMessageLiveLocation',
        'stopMessageLiveLocation',
        'sendVenue',
        'sendContact',
        'sendPoll',
        'sendDice',
        'sendInvoice',
        'sendGame',
        'setGameScore',
        'setMyCommands',
        'editMessageText',
        'editMessageCaption',
        'editMessageMedia',
        'editMessageReplyMarkup',
        'stopPoll',
        'setChatTitle',
        'setChatDescription',
        'setChatStickerSet',
        'deleteChatStickerSet',
        'setPassportDataErrors',
        'sendPaidMedia',
        'sendGift',
        'sendChecklist',
        'editMessageChecklist',
        'sendMessageDraft',
        'postStory',
        'editStory',
        'setBusinessAccountName',
        'setBusinessAccountUsername',
        'setBusinessAccountBio',
        'setBusinessAccountProfilePhoto',
        'deleteAllMessageReactions',
        'deleteMessageReaction',
        'sendRichMessage',
        'sendRichMessageDraft',
        'sendChatJoinRequestWebApp',
        'editEphemeralMessageText',
        'editEphemeralMessageMedia',
        'editEphemeralMessageCaption',
        'editEphemeralMessageReplyMarkup',
        'sendWidget',
        'sendSharedWidget',
        'editMessageWidgetData',
        'editSharedWidgetData',
    ];

    /**
     * @param string $action
     * @return bool
     */
    public static function isValidAction(string $action): bool
    {
        return in_array($action, self::ACTIONS, true);
    }

    /**
     * @param string $action
     * @return bool
     */
    public static function needsDummyParam(string $action): bool
    {
        return in_array($action, self::ACTIONS_NEED_DUMMY_PARAM, true);
    }

    /**
     * @param string $action
     * @return string[]
     */
    public static function inputFileFields(string $action): array
    {
        return self::INPUT_FILE_FIELDS[$action] ?? [];
    }

    /**
     * @param string $action
     * @return bool
     */
    public static function isLimitedMethod(string $action): bool
    {
        return in_array($action, self::LIMITED_METHODS, true);
    }
}
