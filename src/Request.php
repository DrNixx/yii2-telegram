<?php

namespace onix\telegram;

use CURLFile;
use onix\telegram\entities\botCommandScope\BotCommandScope;
use onix\telegram\entities\File;
use onix\telegram\entities\inputMedia\InputEntity;
use onix\telegram\entities\inputMedia\InputMedia;
use onix\telegram\entities\ServerResponse;
use onix\telegram\entities\Update;
use onix\telegram\storage\DbStorage;
use onix\telegram\storage\StorageInterface;
use onix\telegram\exceptions\InvalidBotTokenException;
use onix\telegram\exceptions\TelegramException;
use Yii;
use yii\base\Component;
use yii\base\Exception as BaseException;
use yii\helpers\Json;
use yii\httpclient\Client;

/**
 * Class Request
 *
 * @method ServerResponse getUpdates(array<string, mixed> $data) Use this method to receive incoming updates using
 * long polling (wiki). An Array of Update objects is returned.
 *
 * @method ServerResponse setWebhook(array<string, mixed> $data) Use this method to specify a url and receive incoming
 * updates via an outgoing webhook. Whenever there is an update for the bot, we will send an HTTPS POST request
 * to the specified url, containing a JSON-serialized Update.
 * In case of an unsuccessful request, we will give up after a reasonable amount of attempts. Returns true.
 *
 * @method ServerResponse deleteWebhook() Use this method to remove webhook integration if you decide
 * to switch back to getUpdates. Returns True on success. Requires no parameters.
 *
 * @method ServerResponse getWebhookInfo() Use this method to get current webhook status.
 * Requires no parameters. On success, returns a WebhookInfo object.
 * If the bot is using getUpdates, will return an object with the url field empty.
 *
 * @method ServerResponse getMe() A simple method for testing your bot's auth token.
 * Requires no parameters. Returns basic information about the bot in form of a User object.
 *
 * @method ServerResponse sendMessage(array<string, mixed> $data) Use this method to send text messages.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse forwardMessage(array<string, mixed> $data) Use this method to forward messages of any kind.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse sendPhoto(array<string, mixed> $data) Use this method to send photos.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse sendAudio(array<string, mixed> $data) Use this method to send audio files, if you want
 * Telegram clients to display them in the music player. Your audio must be in the .mp3 format. On success,
 * the sent Message is returned. Bots can currently send audio files of up to 50 MB in size, this
 * limit may be changed in the future.
 *
 * @method ServerResponse sendDocument(array<string, mixed> $data) Use this method to send general files.
 * On success, the sent Message is returned. Bots can currently send files of any type of up to 50 MB in size,
 * this limit may be changed in the future.
 *
 * @method ServerResponse sendSticker(array<string, mixed> $data) Use this method to send .webp stickers.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse sendVideo(array<string, mixed> $data) Use this method to send video files, Telegram clients
 * support mp4 videos (other formats may be sent as Document). On success, the sent Message is returned.
 * Bots can currently send video files of up to 50 MB in size, this limit may be changed in the future.
 *
 * @method ServerResponse sendLivePhoto(array<string, mixed> $data) Use this method to send live photos.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse sendAnimation(array<string, mixed> $data) Use this method to send animation files
 * (GIF or H.264/MPEG-4 AVC video without sound). On success, the sent Message is returned. Bots can currently
 * send animation files of up to 50 MB in size, this limit may be changed in the future.
 *
 * @method ServerResponse sendVoice(array<string, mixed> $data) Use this method to send audio files, if you want
 * Telegram clients to display the file as a playable voice message. For this to work, your audio must be
 * in an .ogg file encoded with OPUS (other formats may be sent as Audio or Document). On success, the sent Message
 * is returned. Bots can currently send voice messages of up to 50 MB in size, this limit may be changed in the future.
 *
 * @method ServerResponse sendVideoNote(array<string, mixed> $data) Use this method to send video messages.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse sendMediaGroup(array<string, mixed> $data) Use this method to send a group of photos or videos
 * as an album. On success, an array of the sent Messages is returned.
 *
 * @method ServerResponse sendLocation(array<string, mixed> $data) Use this method to send point on the map.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse editMessageLiveLocation(array<string, mixed> $data) Use this method to edit live location messages
 * sent by the bot or via the bot (for inline bots). A location can be edited until its live_period expires
 * or editing is explicitly disabled by a call to stopMessageLiveLocation. On success, if the edited message
 * was sent by the bot, the edited Message is returned, otherwise True is returned.
 *
 * @method ServerResponse stopMessageLiveLocation(array<string, mixed> $data) Use this method to stop updating a live location
 * message sent by the bot or via the bot (for inline bots) before live_period expires. On success, if the message
 * was sent by the bot, the sent Message is returned, otherwise True is returned.
 *
 * @method ServerResponse sendVenue(array<string, mixed> $data) Use this method to send information about a venue.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse sendContact(array<string, mixed> $data) Use this method to send phone contacts.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse sendPoll(array<string, mixed> $data) Use this method to send a native poll. A native poll
 * can't be sent to a private chat. On success, the sent Message is returned.
 *
 * Supports Bot API 10.0 parameters: members_only, country_codes, question_media,
 * options[].media and correct_option_ids.
 *
 * @method ServerResponse sendDice(array<string, mixed> $data) Use this method to send a dice, which will have a random
 * value from 1 to 6. On success, the sent Message is returned.
 *
 * @method ServerResponse sendChatAction(array<string, mixed> $data) Use this method when you need to tell the user that
 * something is happening on the bot's side. The status is set for 5 seconds or less (when a message arrives from
 * your bot, Telegram clients clear its typing status). Returns True on success.
 *
 * @method ServerResponse getUserProfilePhotos(array<string, mixed> $data) Use this method to get a list of profile pictures
 * for a user. Returns a UserProfilePhotos object.
 *
 * @method ServerResponse getFile(array<string, mixed> $data) Use this method to get basic info about a file and prepare it
 * for downloading. For the moment, bots can download files of up to 20MB in size. On success, a File object is
 * returned. The file can then be downloaded via the link https://api.telegram.org/file/bot<token>/<file_path>,
 * where <file_path> is taken from the response. It is guaranteed that the link will be valid for at least 1 hour.
 * When the link expires, a new one can be requested by calling getFile again.
 *
 * @method ServerResponse banChatMember(array<string, mixed> $data) Use this method to kick a user from a group,
 * a supergroup or a channel. In the case of supergroups and channels, the user will not be able to return to the group
 * on their own using invite links, etc., unless unbanned first. The bot must be an administrator in the chat for
 * this to work and must have the appropriate admin rights. Returns True on success.
 *
 * @method ServerResponse unbanChatMember(array<string, mixed> $data) Use this method to unban a previously kicked user
 * in a supergroup or channel. The user will not return to the group or channel automatically, but will be able
 * to join via link, etc. The bot must be an administrator for this to work. Returns True on success.
 *
 * @method ServerResponse restrictChatMember(array<string, mixed> $data) Use this method to restrict a user in a supergroup.
 * The bot must be an administrator in the supergroup for this to work and must have the appropriate admin rights.
 * Pass True for all permissions to lift restrictions from a user. Returns True on success.
 *
 * @method ServerResponse promoteChatMember(array<string, mixed> $data) Use this method to promote or demote a user in a
 * supergroup or a channel. The bot must be an administrator in the chat for this to work and must have the appropriate
 * admin rights. Pass False for all boolean parameters to demote a user. Returns True on success.
 *
 * @method ServerResponse banChatSenderChat(array<string, mixed> $data) Use this method to ban a channel chat in a supergroup
 * or a channel. Until the chat is unbanned, the owner of the banned chat won't be able to send messages on behalf
 * of any of their channels. The bot must be an administrator in the supergroup or channel for this to work and must
 * have the appropriate administrator rights. Returns True on success.
 *
 * @method static ServerResponse unbanChatSenderChat(array<string, mixed> $data) Use this method to unban a previously banned
 * channel chat in a supergroup or channel. The bot must be an administrator for this to work and must have
 * the appropriate administrator rights. Returns True on success.
 *
 * @method ServerResponse setChatAdministratorCustomTitle(array<string, mixed> $data) Use this method to set a custom title
 * for an administrator in a supergroup promoted by the bot. Returns True on success.
 *
 * @method ServerResponse setChatPermissions(array<string, mixed> $data) Use this method to set default chat permissions
 * for all members. The bot must be an administrator in the group or a supergroup for this to work and must have
 * the can_restrict_members admin rights. Returns True on success.
 *
 * @method ServerResponse exportChatInviteLink(array<string, mixed> $data) Use this method to generate a new invite link
 * for a chat. Any previously generated link is revoked. The bot must be an administrator in the chat for this to
 * work and must have the appropriate admin rights. Returns the new invite link as String on success.
 *
 * @method static ServerResponse createChatInviteLink(array<string, mixed> $data) Use this method to create an additional invite
 * link for a chat. The bot must be an administrator in the chat for this to work and must have the appropriate
 * admin rights. The link can be revoked using the method revokeChatInviteLink. Returns the new invite
 * link as ChatInviteLink object.
 *
 * @method static ServerResponse editChatInviteLink(array<string, mixed> $data) Use this method to edit a non-primary invite link
 * created by the bot. The bot must be an administrator in the chat for this to work and must have the appropriate
 * admin rights. Returns the edited invite link as a ChatInviteLink object.
 *
 * @method static ServerResponse revokeChatInviteLink(array<string, mixed> $data) Use this method to revoke an invite link created
 * by the bot. If the primary link is revoked, a new link is automatically generated. The bot must be an administrator
 * in the chat for this to work and must have the appropriate admin rights.
 * Returns the revoked invite link as ChatInviteLink object.
 *
 * @method ServerResponse approveChatJoinRequest(array<string, mixed> $data) Use this method to approve a chat join request.
 * The bot must be an administrator in the chat for this to work and must have the can_invite_users
 * administrator right. Returns True on success.
 *
 * @method static ServerResponse declineChatJoinRequest(array<string, mixed> $data) Use this method to decline a chat join request.
 * The bot must be an administrator in the chat for this to work and must have the can_invite_users
 * administrator right. Returns True on success.
 *
 * @method ServerResponse setChatPhoto(array<string, mixed> $data) Use this method to set a new profile photo for the chat.
 * Photos can\'t be changed for private chats. The bot must be an administrator in the chat for this to work and must
 * have the appropriate admin rights. Returns True on success.
 *
 * @method ServerResponse deleteChatPhoto(array<string, mixed> $data) Use this method to delete a chat photo. Photos can\'t
 * be changed for private chats. The bot must be an administrator in the chat for this to work and must have
 * the appropriate admin rights. Returns True on success.
 *
 * @method ServerResponse setChatTitle(array<string, mixed> $data) Use this method to change the title of a chat.
 * Titles can\'t be changed for private chats. The bot must be an administrator in the chat for this to work
 * and must have the appropriate admin rights. Returns True on success.
 *
 * @method ServerResponse setChatDescription(array<string, mixed> $data) Use this method to change the description
 * of a group, a supergroup or a channel. The bot must be an administrator in the chat for this to work
 * and must have the appropriate admin rights. Returns True on success.
 *
 * @method ServerResponse pinChatMessage(array<string, mixed> $data) Use this method to pin a message in a supergroup
 * or a channel. The bot must be an administrator in the chat for this to work and must have the ‘can_pin_messages’
 * admin right in the supergroup or ‘can_edit_messages’ admin right in the channel. Returns True on success.
 *
 * @method ServerResponse unpinChatMessage(array<string, mixed> $data) Use this method to unpin a message in a supergroup
 * or a channel. The bot must be an administrator in the chat for this to work and must have the ‘can_pin_messages’
 * admin right in the supergroup or ‘can_edit_messages’ admin right in the channel. Returns True on success.
 *
 * @method ServerResponse leaveChat(array<string, mixed> $data) Use this method for your bot to leave a group,
 * supergroup or channel. Returns True on success.
 *
 * @method ServerResponse getChat(array<string, mixed> $data) Use this method to get up to date information about
 * the chat (current name of the user for one-on-one conversations, current username of a user, group or channel, etc.).
 * Returns a Chat object on success.
 *
 * @method ServerResponse getChatAdministrators(array<string, mixed> $data) Use this method to get a list of administrators
 * in a chat. On success, returns an Array of ChatMember objects that contains information about all chat administrators
 * except other bots. If the chat is a group or a supergroup and no administrators were appointed,
 * only the creator will be returned.
 *
 * @method ServerResponse getChatMemberCount(array<string, mixed> $data) Use this method to get the number
 * of members in a chat. Returns Int on success.
 *
 * @method ServerResponse getChatMember(array<string, mixed> $data) Use this method to get information about a member
 * of a chat. Returns a ChatMember object on success.
 *
 * @method ServerResponse setChatStickerSet(array<string, mixed> $data) Use this method to set a new group sticker
 * set for a supergroup. The bot must be an administrator in the chat for this to work and must have the appropriate
 * admin rights. Use the field can_set_sticker_set optionally returned in getChat requests to check if the bot can use
 * this method. Returns True on success.
 *
 * @method ServerResponse deleteChatStickerSet(array<string, mixed> $data) Use this method to delete a group sticker set from
 * a supergroup. The bot must be an administrator in the chat for this to work and must have the appropriate
 * admin rights. Use the field can_set_sticker_set optionally returned in getChat requests to check
 * if the bot can use this method. Returns True on success.
 *
 * @method ServerResponse answerCallbackQuery(array<string, mixed> $data) Use this method to send answers to callback queries
 * sent from inline keyboards. The answer will be displayed to the user as a notification at the top of the chat screen
 * or as an alert. On success, True is returned. The callback_query_mode parameter controls how the answer is
 * displayed (notification or alert).
 *
 * @method ServerResponse answerInlineQuery(array<string, mixed> $data) Use this method to send answers to an inline query.
 * On success, True is returned.
 *
 * @method ServerResponse setMyCommands(array<string, mixed> $data) Use this method to change the list of the bot's commands.
 * Returns True on success.
 *
 * @method ServerResponse getMyCommands(?BotCommandScope $scope = null, ?string $language_code = null) Use this method
 * to get the current list of the bot's commands. Returns Array of BotCommand on success.
 *
 * @method ServerResponse deleteMyCommands() Use this method to delete the list of the bot's commands for the given
 * scope and user language. After deletion, higher level commands will be shown to affected users.
 * Returns True on success.
 *
 * @method ServerResponse editMessageText(array<string, mixed> $data) Use this method to edit text and game messages sent
 * by the bot or via the bot (for inline bots). On success, if edited message is sent by the bot, the edited Message
 * is returned, otherwise True is returned. Supports the rich_message parameter.
 *
 * @method ServerResponse editMessageCaption(array<string, mixed> $data) Use this method to edit captions of messages
 * sent by the bot or via the bot (for inline bots). On success, if edited message is sent by the bot,
 * the edited Message is returned, otherwise True is returned.
 *
 * @method ServerResponse editMessageMedia(array<string, mixed> $data) Use this method to edit audio, document, photo,
 * or video messages. On success, if the edited message was sent by the bot, the edited Message is returned,
 * otherwise True is returned.
 *
 * @method ServerResponse editMessageReplyMarkup(array<string, mixed> $data) Use this method to edit only the reply markup
 * of messages sent by the bot or via the bot (for inline bots). On success, if edited message is sent by the bot,
 * the edited Message is returned, otherwise True is returned.
 *
 * @method ServerResponse stopPoll(array<string, mixed> $data) Use this method to stop a poll which was sent by the bot.
 * On success, the stopped Poll with the final results is returned.
 *
 * @method ServerResponse deleteMessage(array<string, mixed> $data) Use this method to delete a message, including service
 * messages, with certain limitations. Returns True on success.
 *
 * @method ServerResponse getStickerSet(array<string, mixed> $data) Use this method to get a sticker set.
 * On success, a StickerSet object is returned.
 *
 * @method ServerResponse uploadStickerFile(array<string, mixed> $data) Use this method to upload a .png file with
 * a sticker for later use in createNewStickerSet and addStickerToSet methods (can be used multiple times).
 * Returns the uploaded File on success.
 *
 * @method ServerResponse createNewStickerSet(array<string, mixed> $data) Use this method to create new sticker set owned
 * by a user. The bot will be able to edit the created sticker set. Returns True on success.
 *
 * @method ServerResponse addStickerToSet(array<string, mixed> $data) Use this method to add a new sticker to a set created
 * by the bot. Returns True on success.
 *
 * @method ServerResponse setStickerPositionInSet(array<string, mixed> $data) Use this method to move a sticker in a set
 * created by the bot to a specific position. Returns True on success.
 *
 * @method ServerResponse deleteStickerFromSet(array<string, mixed> $data) Use this method to delete a sticker from a set
 * created by the bot. Returns True on success.
 *
 * @method ServerResponse setStickerSetThumb(array<string, mixed> $data) Use this method to set the thumbnail of a sticker set.
 * Animated thumbnails can be set for animated sticker sets only. Returns True on success.
 *
 * @method ServerResponse sendInvoice(array<string, mixed> $data) Use this method to send invoices.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse answerShippingQuery(array<string, mixed> $data) If you sent an invoice requesting a shipping address
 * and the parameter is_flexible was specified, the Bot API will send an Update with a shipping_query field to the bot.
 * Use this method to reply to shipping queries. On success, True is returned.
 *
 * @method ServerResponse answerPreCheckoutQuery(array<string, mixed> $data) Once the user has confirmed their payment
 * and shipping details, the Bot API sends the final confirmation in the form of an Update with the field
 * pre_checkout_query. Use this method to respond to such pre-checkout queries. On success, True is returned.
 *
 * @method ServerResponse setPassportDataErrors(array<string, mixed> $data) Informs a user that some of the Telegram Passport
 * elements they provided contains errors. The user will not be able to re-submit their Passport to you until the
 * errors are fixed (the contents of the field for which you returned the error must change). Returns True on success.
 * Use this if the data submitted by the user doesn't satisfy the standards your service requires for any reason.
 * For example, if a birthday date seems invalid, a submitted document is blurry, a scan shows evidence of tampering,
 * etc. Supply some details in the error message to make sure the user knows how to correct the issues.
 *
 * @method ServerResponse sendGame(array<string, mixed> $data) Use this method to send a game.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse setGameScore(array<string, mixed> $data) Use this method to set the score of the specified
 * user in a game. On success, if the message was sent by the bot, returns the edited Message, otherwise returns True.
 * Returns an error, if the new score is not greater than the user's current score in the chat and force is False.
 *
 * @method ServerResponse getGameHighScores(array<string, mixed> $data) Use this method to get data for high score tables.
 * Will return the score of the specified user and several of his neighbors in a game.
 * On success, returns an Array of GameHighScore objects.
 *
 * @method ServerResponse getStarTransactions(array<string, mixed> $data) Use this method to get a list of
 * transactions made by the bot. Returns a StarTransactions object.
 *
 * @method ServerResponse sendPaidMedia(array<string, mixed> $data) Use this method to send paid media.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse createInvoiceLink(array<string, mixed> $data) Use this method to create a link for an invoice.
 * Returns the created invoice link as String on success.
 *
 * @method ServerResponse editUserStarSubscription(array<string, mixed> $data) Use this method to edit a subscription
 * to a channel or a chat using Telegram Stars. Returns True on success.
 *
 * @method ServerResponse setUserEmojiStatus(array<string, mixed> $data) Use this method to change the emoji status
 * of a user. Returns True on success.
 *
 * @method ServerResponse savePreparedInlineMessage(array<string, mixed> $data) Stores a message that can be sent
 * by a user of a Mini App. Returns a PreparedInlineMessage object.
 *
 * @method ServerResponse getAvailableGifts(array<string, mixed> $data) Returns the list of gifts that can be sent
 * by the bot to users. Requires no parameters. Returns a Gifts object.
 *
 * @method ServerResponse getUserGifts(array<string, mixed> $data) Use this method to get a list of gifts received
 * and owned by a user. Returns an OwnedGifts object.
 *
 * @method ServerResponse getChatGifts(array<string, mixed> $data) Use this method to get a list of gifts received
 * and owned by a chat. Returns an OwnedGifts object.
 *
 * @method ServerResponse sendGift(array<string, mixed> $data) Sends a gift to the given user. The gift can't be
 * converted to Telegram Stars by the user. Returns True on success.
 *
 * @method ServerResponse verifyUser(array<string, mixed> $data) Verifies a user on behalf of the organization
 * which is represented by the bot. Returns True on success. Supports the custom_description_user and
 * custom_description_chat parameters.
 *
 * @method ServerResponse verifyChat(array<string, mixed> $data) Verifies a chat on behalf of the organization
 * which is represented by the bot. Returns True on success. Supports the custom_description_user and
 * custom_description_chat parameters.
 *
 * @method ServerResponse removeUserVerification(array<string, mixed> $data) Removes verification from a user who
 * is currently verified on behalf of the organization represented by the bot. Returns True on success.
 *
 * @method ServerResponse removeChatVerification(array<string, mixed> $data) Removes verification from a chat that
 * is currently verified on behalf of the organization represented by the bot. Returns True on success.
 *
 * @method ServerResponse sendChecklist(array<string, mixed> $data) Use this method to send a checklist.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse editMessageChecklist(array<string, mixed> $data) Use this method to edit a checklist.
 * On success, the edited Message is returned.
 *
 * @method ServerResponse getMyStarBalance(array<string, mixed> $data) A method to get the current Telegram Stars
 * balance of the bot. Returns a StarAmount object.
 *
 * @method ServerResponse approveSuggestedPost(array<string, mixed> $data) Use this method to approve a suggested
 * post in a direct messages chat. Returns True on success.
 *
 * @method ServerResponse declineSuggestedPost(array<string, mixed> $data) Use this method to decline a suggested
 * post in a direct messages chat. Returns True on success.
 *
 * @method ServerResponse postStory(array<string, mixed> $data) Use this method to post a story.
 * Returns a Story object on success.
 *
 * @method ServerResponse editStory(array<string, mixed> $data) Use this method to edit a story.
 * Returns a Story object on success.
 *
 * @method ServerResponse deleteStory(array<string, mixed> $data) Use this method to delete a story.
 * Returns True on success.
 *
 * @method ServerResponse repostStory(array<string, mixed> $data) Use this method to repost a story.
 * Returns a Story object on success.
 *
 * @method ServerResponse sendMessageDraft(array<string, mixed> $data) Use this method to stream a partial message
 * to be shown while the message is being generated. Returns True on success.
 *
 * @method ServerResponse setMyProfilePhoto(array<string, mixed> $data) Changes the profile photo of the bot.
 * Returns True on success.
 *
 * @method ServerResponse removeMyProfilePhoto(array<string, mixed> $data) Removes the profile photo of the bot.
 * Returns True on success.
 *
 * @method ServerResponse getUserProfileAudios(array<string, mixed> $data) Use this method to get a list of profile
 * audios of a user. Returns a UserProfileAudios object.
 *
 * @method ServerResponse setChatMemberTag(array<string, mixed> $data) Use this method to set a tag for a regular
 * member, administrator, or the creator of a chat. Returns True on success.
 *
 * @method ServerResponse getBusinessConnection(array<string, mixed> $data) Use this method to get information about
 * the connection of the bot with a business account. Returns a BusinessConnection object on success.
 *
 * @method ServerResponse readBusinessMessage(array<string, mixed> $data) Marks incoming message as read on behalf
 * of a business account. Returns True on success.
 *
 * @method ServerResponse deleteBusinessMessages(array<string, mixed> $data) Delete messages on behalf of a business
 * account. Returns True on success.
 *
 * @method ServerResponse setBusinessAccountName(array<string, mixed> $data) Sets the name of a business account.
 * Returns True on success.
 *
 * @method ServerResponse setBusinessAccountUsername(array<string, mixed> $data) Sets the username of a business
 * account. Returns True on success.
 *
 * @method ServerResponse setBusinessAccountBio(array<string, mixed> $data) Sets the bio of a business account.
 * Returns True on success.
 *
 * @method ServerResponse setBusinessAccountProfilePhoto(array<string, mixed> $data) Sets the profile photo of
 * a business account. Returns True on success.
 *
 * @method ServerResponse removeBusinessAccountProfilePhoto(array<string, mixed> $data) Removes the current profile
 * photo of a business account. Returns True on success.
 *
 * @method ServerResponse setBusinessAccountGiftSettings(array<string, mixed> $data) Sets the gift settings for
 * a business account. Returns True on success.
 *
 * @method ServerResponse getBusinessAccountStarBalance(array<string, mixed> $data) Returns the amount of Telegram
 * Stars owned by a business account. Returns a StarAmount object on success.
 *
 * @method ServerResponse transferBusinessAccountStars(array<string, mixed> $data) Transfers Telegram Stars from
 * a business account to the bot. Returns True on success.
 *
 * @method ServerResponse getBusinessAccountGifts(array<string, mixed> $data) Returns the gifts received and owned
 * by a business account. Returns an OwnedGifts object on success.
 *
 * @method ServerResponse convertGiftToStars(array<string, mixed> $data) Converts a given regular gift to Telegram
 * Stars for a business account. Returns True on success.
 *
 * @method ServerResponse upgradeGift(array<string, mixed> $data) Upgrades a given regular gift to a unique gift.
 * Returns True on success.
 *
 * @method ServerResponse transferGift(array<string, mixed> $data) Transfers an owned unique gift to another user.
 * Returns True on success.
 *
 * @method ServerResponse giftPremiumSubscription(array<string, mixed> $data) Gifts a Telegram Premium subscription
 * to the given user. Returns True on success.
 *
 * @method ServerResponse getUniqueGift(array<string, mixed> $data) Use this method to get information about
 * a unique gift. Returns a UniqueGift object on success.
 *
 * @method ServerResponse deleteBusinessAccountGift(array<string, mixed> $data) Deletes a gift from a business
 * account. Returns True on success.
 *
 * @method ServerResponse getManagedBotToken(array<string, mixed> $data) Returns the token of the managed bot.
 * Returns a String on success.
 *
 * @method ServerResponse replaceManagedBotToken(array<string, mixed> $data) Replaces the token of the managed bot.
 * Returns a String on success.
 *
 * @method ServerResponse savePreparedKeyboardButton(array<string, mixed> $data) Stores a keyboard button that can
 * be used by a user within a Mini App. Returns a PreparedKeyboardButton object on success.
 *
 * @method ServerResponse answerGuestQuery(array<string, mixed> $data) Use this method to answer a guest query.
 * Returns a SentGuestMessage object on success.
 *
 * @method ServerResponse deleteAllMessageReactions(array<string, mixed> $data) Use this method to remove all
 * reactions from a message. Returns True on success.
 *
 * @method ServerResponse deleteMessageReaction(array<string, mixed> $data) Use this method to remove a reaction
 * from a message. Returns True on success.
 *
 * @method ServerResponse getManagedBotAccessSettings(array<string, mixed> $data) Use this method to get the access
 * settings of a managed bot. Returns a BotAccessSettings object on success.
 *
 * @method ServerResponse setManagedBotAccessSettings(array<string, mixed> $data) Use this method to set the access
 * settings of a managed bot. Returns True on success.
 *
 * @method ServerResponse getUserPersonalChatMessages(array<string, mixed> $data) Use this method to get messages
 * from a personal chat of a user. On success, an array of Message objects is returned.
 *
 * @method ServerResponse sendRichMessage(array<string, mixed> $data) Use this method to send a rich message.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse sendRichMessageDraft(array<string, mixed> $data) Use this method to stream a partial
 * rich message while it is being generated. Accepts ephemeral_message_parameters and can_stop.
 * Returns True on success.
 *
 * @method ServerResponse answerChatJoinRequestQuery(array<string, mixed> $data) Use this method to answer a chat
 * join request query. Returns True on success.
 *
 * @method ServerResponse sendChatJoinRequestWebApp(array<string, mixed> $data) Use this method to send a Web App
 * to a user who sent a join request. Returns True on success.
 *
 * @method ServerResponse editEphemeralMessageText(array<string, mixed> $data) Use this method to edit an ephemeral
 * text message. Accepts ephemeral_message_parameters, keep_on_stop and replace_callback_query_message.
 * On success, the edited Message is returned.
 *
 * @method ServerResponse editEphemeralMessageMedia(array<string, mixed> $data) Use this method to edit an ephemeral
 * media message. Accepts ephemeral_message_parameters, keep_on_stop and replace_callback_query_message.
 * On success, the edited Message is returned.
 *
 * @method ServerResponse editEphemeralMessageCaption(array<string, mixed> $data) Use this method to edit an ephemeral
 * message caption. Accepts ephemeral_message_parameters, keep_on_stop and replace_callback_query_message.
 * On success, the edited Message is returned.
 *
 * @method ServerResponse editEphemeralMessageReplyMarkup(array<string, mixed> $data) Use this method to edit an
 * ephemeral message reply markup. Accepts ephemeral_message_parameters, keep_on_stop and
 * replace_callback_query_message. On success, the edited Message is returned.
 *
 * @method ServerResponse deleteEphemeralMessage(array<string, mixed> $data) Use this method to delete an ephemeral
 * message. Accepts ephemeral_message_parameters, keep_on_stop and replace_callback_query_message.
 * Returns True on success.
 *
 * @method ServerResponse sendWidget(array<string, mixed> $data) Use this method to send a widget message.
 * On success, the sent Message is returned.
 *
 * @method ServerResponse sendSharedWidget(array<string, mixed> $data) Use this method to send a shared widget
 * message. On success, the sent Message is returned.
 *
 * @method ServerResponse answerWidgetQuery(array<string, mixed> $data) Use this method to answer a widget query.
 * Returns True on success.
 *
 * @method ServerResponse editMessageWidgetData(array<string, mixed> $data) Use this method to edit the data of
 * a widget message. On success, the edited Message is returned.
 *
 * @method ServerResponse editSharedWidgetData(array<string, mixed> $data) Use this method to edit the data of
 * a shared widget message. On success, the edited Message is returned.
 *
 * @method ServerResponse getChatShareThemeBackdrops(array<string, mixed> $data) Use this method to get a list of
 * available chat share theme backdrops. On success, an array of ChatShareThemeBackdrop objects is returned.
 *
 * @method ServerResponse setMySettings(array<string, mixed> $data) Use this method to change the bot's settings.
 * Returns True on success.
 */
class Request extends Component
{
    public const EVENT_AFTER_SEND = 'afterSend';

    /**
     * URI of the Telegram API
     *
     * @var string
     */
    public string $api_base_uri = 'https://api.telegram.org';

    /**
     * HTTP client instance.
     *
     * @var Client|null
     */
    public ?Client $client = null;

    /**
     * Request limiter
     *
     * @var boolean
     */
    public bool $limiter_enabled = true;

    /**
     * Request limiter's interval between checks
     *
     * @var float|int
     */
    public int|float $limiter_interval = 60;

    /**
     * Telegram object
     *
     * @var Telegram
     */
    public Telegram $telegram;

    /**
     * Storage implementation.
     *
     * @var StorageInterface|null
     */
    public ?StorageInterface $storage = null;

    private ?RequestLimiterGuard $_limiterGuard = null;

    /**
     * Get the request limiter guard, creating it if needed.
     */
    public function getLimiterGuard(): RequestLimiterGuard
    {
        if ($this->_limiterGuard === null || $this->_limiterGuard->getStorage() !== $this->getStorage()) {
            $this->_limiterGuard = new RequestLimiterGuard($this->getStorage());
        }

        return $this->_limiterGuard;
    }

    /**
     * Get the storage implementation.
     *
     * Falls back to the storage of the bound Telegram component, so a storage configured
     * on `telegram` is shared by the limiter and sendToActiveChats(); otherwise a default
     * DbStorage is created.
     */
    public function getStorage(): StorageInterface
    {
        if ($this->storage !== null) {
            return $this->storage;
        }

        if (isset($this->telegram)) {
            return $this->telegram->getStorage();
        }

        return $this->storage = new DbStorage();
    }

    /**
     * Get the current action that is being executed
     *
     * @var string|null
     */
    private ?string $_current_action = null;

    /**
     * Last HTTP execution error message
     *
     * @var string|null
     */
    private ?string $_last_error = null;

    public function init(): void
    {
        parent::init();
        if ($this->client === null) {
            $this->client = new Client([
                'transport' => 'yii\httpclient\CurlTransport'
            ]);
        }
    }

    /**
     * @deprecated
     * Initialize
     *
     * @param Telegram $telegram
     */
    public function initialize(Telegram $telegram): void
    {
        $this->telegram = $telegram;
    }

    /**
     * Set input from custom input or stdin and return it
     *
     * @return string
     * @throws TelegramException
     */
    public function getInput(): string
    {
        $input = file_get_contents('php://input');

        // Make sure we have a string to work with.
        if (!is_string($input)) {
            throw new TelegramException('Input must be a string!');
        }

        Yii::info($input, 'telegram-update');

        return $input;
    }

    /**
     * Properly set up the request params
     *
     * If any item of the array is a resource, reformat it to a multipart request.
     * Else, just return the passed data as form params.
     *
     * @param array<string, mixed> $data
     *
     * @return array<int|string, mixed>
     */
    private function setUpRequestParams(string $action, array $data): array
    {
        $has_resource = false;
        $multipart    = [];

        foreach ($data as $key => &$item) {
            if ($key === 'media') {
                // Magical media input helper.
                $item = $this->mediaInputHelper($item, $has_resource, $multipart);
            } elseif (in_array($key, ApiSpec::inputFileFields($action), true)) {
                // Allow absolute paths to local files.
                if (is_string($item) && file_exists($item)) {
                    $item = new CURLFile($item);
                }
            } elseif (is_array($item) || is_object($item)) {
                // Convert any nested arrays or objects into JSON strings.
                $item = Json::encode($item);
            }

            // Reformat data array in multipart way if it contains a resource
            $has_resource = $has_resource || $item instanceof CURLFile;
            $multipart[]  = ['name' => $key, 'contents' => $item];
        }
        unset($item);

        if ($has_resource) {
            return $multipart;
        }

        return $data;
    }

    /**
     * Magical input media helper to simplify passing media.
     *
     * This allows the following:
     * Request::editMessageMedia([
     *     ...
     *     'media' => new InputMediaPhoto([
     *         'caption' => 'Caption!',
     *         'media' => Request::encodeFile($local_photo),
     *     ]),
     * ]);
     * and
     * Request::sendMediaGroup([
     *     'media' => [
     *         new InputMediaPhoto(['media' => Request::encodeFile($local_photo_1)]),
     *         new InputMediaPhoto(['media' => Request::encodeFile($local_photo_2)]),
     *         new InputMediaVideo(['media' => Request::encodeFile($local_video_1)]),
     *     ],
     * ]);
     * and even
     * Request::sendMediaGroup([
     *     'media' => [
     *         new InputMediaPhoto(['media' => $local_photo_1]),
     *         new InputMediaPhoto(['media' => $local_photo_2]),
     *         new InputMediaVideo(['media' => $local_video_1]),
     *     ],
     * ]);
     *
     * @param mixed $item
     * @param bool $has_resource
     * @param array<int, array<string, mixed>> $multipart
     *
     * @return string
     */
    private function mediaInputHelper(mixed $item, bool &$has_resource, array &$multipart): string
    {
        $was_array = is_array($item);
        $was_array || $item = [$item];

        foreach ($item as $media_item) {
            if (!($media_item instanceof InputMedia)) {
                continue;
            }

            // Make a list of all possible media that can be handled by the helper.
            $possible_medias = array_filter([
                'media' => $media_item->getMedia(),
                'thumb' => $media_item->getThumb(),
            ]);

            foreach ($possible_medias as $type => $media) {
                // Allow absolute paths to local files.
                if (is_string($media) && file_exists($media)) {
                    $media = new CURLFile($media);
                }

                if ($media instanceof CURLFile) {
                    $has_resource = true;
                    $unique_key = uniqid($type . '_');
                    $multipart[] = ['name' => $unique_key, 'contents' => $media];

                    // We're literally overwriting the passed media type data!
                    if ($media_item instanceof InputEntity) {
                        $media_item->setAttribute($type, 'attach://' . $unique_key);
                    }
                }
            }
        }

        $was_array || $item = reset($item);

        return Json::encode($item);
    }

    /**
     * Get the current action that's being executed
     *
     * @return string|null
     */
    public function getCurrentAction(): ?string
    {
        return $this->_current_action;
    }

    /**
     * Execute HTTP Request
     *
     * @param string $action Action to execute
     * @param array<string, mixed> $data Data to attach to the execution
     *
     * @return mixed Result of the HTTP Request
     */
    protected function execute(string $action, array $data = []): mixed
    {
        $result = null;
        $this->_last_error = null;
        $request_params = $this->setUpRequestParams($action, $data);

        if ($this->client === null) {
            throw new TelegramException('HTTP client is not initialized!');
        }

        try {
            $response = $this->client->createRequest()
                ->setFormat(Client::FORMAT_CURL)
                ->setMethod('post')
                ->setUrl("{$this->api_base_uri}/bot{$this->telegram->apiKey}/{$action}")
                ->setData($request_params)
                ->send();
            if ($response->isOk) {
                $result = $response->data;
            } else {
                Yii::error(['Invalid response', print_r($response, true)], 'telegram');
            }

            //Logging getUpdates Update
            if ($action === 'getUpdates') {
                Yii::info($result, 'telegram-update');
            }
        } catch (BaseException $e) {
            $this->_last_error = $e->getMessage();
            Yii::error(['Request execution error', $action, $e->getMessage()], 'telegram');
            $result = null;
        } finally {
            //Logging verbose debug output
            Yii::debug(['Request data:', print_r($data, true)], 'telegram');
            Yii::debug(['Response data:', print_r($result, true)], 'telegram');
        }

        return $result;
    }

    /**
     * Download file
     *
     * @param File $file
     *
     * @return boolean
     * @throws TelegramException
     */
    public function downloadFile(File $file): bool
    {
        if (empty($this->telegram->downloadPath)) {
            throw new TelegramException('Download path not set!');
        }

        $tg_file_path = $file->getAttribute('filePath');
        if (
            !is_string($tg_file_path)
            || $tg_file_path === ''
            || str_contains($tg_file_path, "\0")
            || str_starts_with($tg_file_path, '/')
            || str_starts_with($tg_file_path, '\\')
            || preg_match('#^[a-zA-Z]:#', $tg_file_path) === 1
        ) {
            throw new TelegramException('Invalid file path!');
        }

        $segments = preg_split('#[/\\\\]+#', $tg_file_path);
        if ($segments === false) {
            throw new TelegramException('Invalid file path!');
        }
        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                throw new TelegramException('Invalid file path!');
            }
        }

        $base_dir = Yii::getAlias($this->telegram->downloadPath);
        $real_base = realpath($base_dir);
        // Build the target from the canonical base dir (if it exists) so symlinks and
        // mixed separators in downloadPath do not break the containment check below.
        $base = $real_base !== false ? $real_base : rtrim($base_dir, '/\\');
        $file_path = $base . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $segments);

        if (!str_starts_with($file_path, $base . DIRECTORY_SEPARATOR)) {
            throw new TelegramException('Invalid file path!');
        }

        $file_dir = dirname($file_path);
        if (!is_dir($file_dir)) {
            if (!mkdir($file_dir, 0755, true) && !is_dir($file_dir)) {
                Yii::error('Directory ' . $file_dir . ' can\'t be created', 'telegram');
                throw new TelegramException('Directory ' . $file_dir . ' can\'t be created');
            }
        }

        if ($this->client === null) {
            return false;
        }

        try {
            $fp = fopen($file_path, 'w+');
            if ($fp === false) {
                Yii::error('File ' . $file_path . ' can\'t be opened for writing', 'telegram');
                return false;
            }

            try {
                $response = $this->client->createRequest()
                    ->setMethod('GET')
                    ->setUrl("{$this->api_base_uri}/file/bot{$this->telegram->apiKey}/{$tg_file_path}")
                    ->setOutputFile($fp)
                    ->send();
            } finally {
                if (!fclose($fp)) {
                    Yii::error('File ' . $file_path . ' can\'t be closed', 'telegram');
                }
            }

            return $response->isOk && (filesize($file_path) > 0);
        } catch (BaseException $e) {
            Yii::error('File download error: ' . $e->getMessage(), 'telegram');
            return false;
        }
    }

    /**
     * Send command
     *
     * @todo Write debug entry on failure
     *
     * @param string $action
     * @param array<string, mixed> $data
     *
     * @return ServerResponse
     *
     * @throws TelegramException
     */
    public function send(string $action, array $data = []): ServerResponse
    {
        $this->ensureValidAction($action);
        $this->addDummyParamIfNecessary($action, $data);

        self::ensureNonEmptyData($data);

        $this->limitTelegramRequests($action, $data);

        // Remember which action is currently being executed.
        $this->_current_action = $action;

        try {
            $raw_response = $this->execute($action, $data);

            if (null === $raw_response) {
                $reason = $this->_last_error !== null ? ': ' . $this->_last_error : '';
                Yii::debug('Invalid response from Telegram API' . $reason, 'telegram');
                throw new TelegramException('Telegram returned an invalid response' . $reason . '!');
            }

            $response = new ServerResponse($raw_response);

            if (!$response->isOk() && $response->errorCode === 401 && $response->description === 'Unauthorized') {
                throw new InvalidBotTokenException();
            }

            $event = new AfterSendEvent();
            $event->response = $response;
            $this->trigger(self::EVENT_AFTER_SEND, $event);

            return $response;
        } finally {
            // Reset current action after completion.
            $this->_current_action = null;
        }
    }

    /**
     * Add a dummy parameter if the passed action requires it.
     *
     * If a method doesn't require parameters, we need to add a dummy one anyway,
     * because of some cURL version failed POST request without parameters.
     *
     * @param string $action
     * @param array<string, mixed> $data
     * @todo Would be nice to find a better solution for this!
     *
     */
    protected function addDummyParamIfNecessary(string $action, array &$data): void
    {
        if (ApiSpec::needsDummyParam($action)) {
            // Can be anything, using a single letter to minimise request size.
            $data = ['d' => 'd'];
        }
    }

    /**
     * Make sure the data isn't empty, else throw an exception
     *
     * @param array<string, mixed> $data
     *
     * @throws TelegramException
     */
    private static function ensureNonEmptyData(array $data): void
    {
        if (count($data) === 0) {
            throw new TelegramException('Data is empty!');
        }
    }

    /**
     * Make sure the action is valid, else throw an exception
     *
     * @param string $action
     *
     * @throws TelegramException
     */
    private function ensureValidAction(string $action): void
    {
        if (!ApiSpec::isValidAction($action)) {
            throw new TelegramException('The action "' . $action . '" doesn\'t exist!');
        }
    }

    /**
     * Use this method to send text messages. On success, the sent Message is returned
     *
     * @link https://core.telegram.org/bots/api#sendmessage
     *
     * @param array<string, mixed> $data
     *
     * @return ServerResponse
     *
     * @throws TelegramException
     */
    public function sendMessage(array $data): ServerResponse
    {
        $text = $data['text'];

        do {
            //Chop off and send the first message
            $data['text'] = mb_substr($text, 0, 4096);
            $response = $this->send('sendMessage', $data);

            //Prepare the next message
            $text = mb_substr($text, 4096);
        } while (mb_strlen($text, 'UTF-8') > 0);

        return $response;
    }

    /**
     * Any called method should be relayed to the `send` method.
     *
     * @param string $name
     * @param array<int, mixed> $params
     *
     * @return ServerResponse
     */
    public function __call($name, $params)
    {
        // Make sure to add the action being called as the first parameter to be passed.
        array_unshift($params, $name);

        // @todo Use splat operator for unpacking when we move to PHP 5.6+
        return call_user_func_array([$this, 'send'], $params);
    }

    /**
     * Return an empty Server Response
     *
     * No request to telegram are sent, this function is used in commands that
     * don't need to fire a message after execution
     *
     * @return ServerResponse
     */
    public function emptyResponse(): ServerResponse
    {
        return new ServerResponse(['ok' => true, 'result' => true]);
    }

    /**
     * Send message to all active chats
     *
     * @param string $callback_function
     * @param array<string, mixed> $data
     * @param array<string, mixed> $select_chats_params
     *
     * @return ServerResponse[]
     *
     * @throws TelegramException
     */
    public function sendToActiveChats(
        string $callback_function,
        array $data,
        array $select_chats_params
    ): array {
        $this->ensureValidAction($callback_function);

        $chats = $this->getStorage()->chatSearch($select_chats_params);

        $results = [];
        if (is_array($chats)) {
            foreach ($chats as $row) {
                $data['chat_id'] = $row->_id;
                $results[] = $this->send($callback_function, $data);
            }
        }

        return $results;
    }

    /**
     * Enable request limiter
     *
     * @param bool $enable
     * @param array<string, mixed> $options
     *
     * @throws TelegramException
     */
    public function setLimiter(bool $enable = true, array $options = []): void
    {
        $guard = $this->getLimiterGuard();
        $guard->setLimiter($enable, $options);
        $this->limiter_enabled = $guard->isEnabled();
        $this->limiter_interval = $guard->getInterval();
    }

    /**
     * This functions delays API requests to prevent reaching Telegram API limits
     *  Can be disabled while in execution by 'Request::setLimiter(false)'
     *
     * @link https://core.telegram.org/bots/faq#my-bot-is-hitting-limits-how-do-i-avoid-this
     *
     * @param string $action
     * @param array<string, mixed> $data
     *
     * @throws TelegramException
     */
    private function limitTelegramRequests(string $action, array $data = []): void
    {
        $guard = $this->getLimiterGuard();
        $guard->setLimiter($this->limiter_enabled, ['interval' => $this->limiter_interval]);
        $guard->limit($action, $data);
    }

    /**
     * Use this method to kick a user from a group, a supergroup or a channel. In the case of supergroups and channels, the user will not be able to return to the group on their own using invite links, etc., unless unbanned first. The bot must be an administrator in the chat for this to work and must have the appropriate admin rights. Returns True on success.
     *
     * @deprecated
     * @see Request::banChatMember()
     *
     * @param array<string, mixed> $data
     *
     * @return ServerResponse
     */
    public function kickChatMember(array $data = []): ServerResponse
    {
        return self::banChatMember($data);
    }

    /**
     * Use this method to get a list of administrators in a chat. On success, returns an Array of ChatMember objects
     * that contains information about all chat administrators except other bots. If the chat is a group or a
     * supergroup and no administrators were appointed, only the creator will be returned.
     *
     * @param array<string, mixed> $data
     * @return ServerResponse
     *
     * @deprecated
     * @see Request::getChatMemberCount()
     */
    public function getChatMembersCount(array $data = []): ServerResponse
    {
        return self::getChatMemberCount($data);
    }
}
