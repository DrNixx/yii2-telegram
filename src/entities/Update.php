<?php

namespace onix\telegram\entities;

use onix\telegram\entities\business\BusinessConnection;
use onix\telegram\entities\business\BusinessMessagesDeleted;
use onix\telegram\entities\chatBoost\ChatBoostRemoved;
use onix\telegram\entities\chatBoost\ChatBoostUpdated;
use onix\telegram\entities\guest\SentGuestMessage;
use onix\telegram\entities\managedBot\ManagedBotUpdated;
use onix\telegram\entities\payments\PreCheckoutQuery;
use onix\telegram\entities\payments\ShippingQuery;
use onix\telegram\entities\reaction\MessageReactionCountUpdated;
use onix\telegram\entities\reaction\MessageReactionUpdated;
use onix\telegram\entities\widget\SharedWidgetQuery;
use onix\telegram\entities\widget\WidgetQuery;

/**
 * Class Update
 *
 * @link https://core.telegram.org/bots/api#update
 *
 * @property-read int $updateId The update's unique identifier. Update identifiers start from a certain positive number
 * and increase sequentially. This ID becomes especially handy if you’re using Webhooks, since it allows you to ignore
 * repeated updates or to restore the correct update sequence, should they get out of order.
 *
 * @property-read Message|null $message Optional. New incoming message of any kind — text, photo, sticker, etc.
 * @property-read EditedMessage|null $editedMessage Optional.
 * New version of a message that is known to the bot and was edited
 *
 * @property-read ChannelPost|null $channelPost Optional. New post in the channel,
 * can be any kind — text, photo, sticker, etc.
 *
 * @property-read EditedChannelPost|null $editedChannelPost Optional. New version of a post in the channel that is known to
 * the bot and was edited
 *
 * @property-read MessageReactionUpdated|null $messageReaction Optional. A reaction to a message was changed by a user.
 * The bot must be an administrator in the chat and must explicitly specify "message_reaction" in the list
 * of allowed_updates to receive these updates. The update isn't received for reactions set by bots.
 *
 * @property-read MessageReactionCountUpdated|null $messageReactionCount Optional. Reactions to a message with anonymous
 * reactions were changed. The bot must be an administrator in the chat and must explicitly specify
 * "message_reaction_count" in the list of allowed_updates to receive these updates. The updates are grouped
 * and can be sent with delay up to a few minutes.
 *
 * @property-read InlineQuery|null $inlineQuery Optional. New incoming inline query
 * @property-read ChosenInlineResult|null $chosenInlineResult Optional. The result of an inline query that was chosen
 * by a user and sent to their chat partner.
 *
 * @property-read CallbackQuery|null $callbackQuery Optional. New incoming callback query
 * @property-read ShippingQuery|null $shippingQuery Optional. New incoming shipping query.
 * Only for invoices with flexible price
 *
 * @property-read PreCheckoutQuery|null $preCheckoutQuery Optional. New incoming pre-checkout query.
 * Contains full information about checkout
 *
 * @property-read Poll|null $poll Optional. New poll state. Bots receive only updates about polls,
 * which are sent or stopped by the bot
 *
 * @property-read PollAnswer|null $pollAnswer Optional. A user changed their answer in a non-anonymous poll.
 * Bots receive new votes only in polls that were sent by the bot itself.
 *
 * @property-read ChatMemberUpdated|null $myChatMember Optional. The bot's chat member status was updated in a chat.
 * For private chats, this update is received only when the bot is blocked or unblocked by the user.
 *
 * @property-read ChatMemberUpdated|null $chatMember Optional. A chat member's status was updated in a chat.
 * The bot must be an administrator in the chat and must explicitly specify “chat_member” in the list of
 * allowed_updates to receive these updates.
 *
 * @property-read ChatJoinRequest|null $chatJoinRequest Optional. A request to join the chat has been sent. The bot
 * must have the can_invite_users administrator right in the chat to receive these updates.
 *
 * @property-read ChatBoostUpdated|null $chatBoost Optional. A chat boost was added or changed. The bot must be
 * an administrator in the chat to receive these updates.
 *
 * @property-read ChatBoostRemoved|null $removedChatBoost Optional. A boost was removed from a chat. The bot must be
 * an administrator in the chat to receive these updates.
 *
 * @property-read BusinessConnection|null $businessConnection Optional. The bot was connected to or disconnected from
 * a business account
 * @property-read Message|null $businessMessage Optional. New incoming message of any kind from a business account
 * @property-read EditedMessage|null $editedBusinessMessage Optional. New version of a message from a business account
 * @property-read BusinessMessagesDeleted|null $deletedBusinessMessages Optional. Messages were deleted from a
 * business account
 *
 * @property-read ManagedBotUpdated|null $managedBot Optional. A new bot was created to be managed by the bot, or the
 * token or owner of a managed bot was changed
 *
 * @property-read SentGuestMessage|null $guestMessage Optional. A guest message was sent by the bot
 *
 * @property-read BotSubscriptionUpdated|null $subscription Optional. The bot's subscription was updated
 * @property-read MessageGenerationStopped|null $stoppedMessageGeneration Optional. Message generation was stopped
 * @property-read WidgetQuery|null $widgetQuery Optional. New incoming widget query
 * @property-read SharedWidgetQuery|null $sharedWidgetQuery Optional. New incoming shared widget query
 */
class Update extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return [
            'updateId',
            'message',
            'editedMessage',
            'channelPost',
            'editedChannelPost',
            'messageReaction',
            'messageReactionCount',
            'inlineQuery',
            'chosenInlineResult',
            'callbackQuery',
            'shippingQuery',
            'preCheckoutQuery',
            'poll',
            'pollAnswer',
            'myChatMember',
            'chatMember',
            'chatJoinRequest',
            'chatBoost',
            'removedChatBoost',
            'businessConnection',
            'businessMessage',
            'editedBusinessMessage',
            'deletedBusinessMessages',
            'managedBot',
            'guestMessage',
            'subscription',
            'stoppedMessageGeneration',
            'widgetQuery',
            'sharedWidgetQuery',
        ];
    }

    /**
     * @inheritDoc
     */
    protected function subEntities(): array
    {
        return [
            'message' => Message::class,
            'editedMessage' => EditedMessage::class,
            'channelPost' => ChannelPost::class,
            'editedChannelPost' => EditedChannelPost::class,
            'messageReaction' => MessageReactionUpdated::class,
            'messageReactionCount' => MessageReactionCountUpdated::class,
            'inlineQuery' => InlineQuery::class,
            'chosenInlineResult' => ChosenInlineResult::class,
            'callbackQuery' => CallbackQuery::class,
            'shippingQuery' => ShippingQuery::class,
            'preCheckoutQuery' => PreCheckoutQuery::class,
            'poll' => Poll::class,
            'pollAnswer' => PollAnswer::class,
            'myChatMember' => ChatMemberUpdated::class,
            'chatMember' => ChatMemberUpdated::class,
            'chatJoinRequest' => ChatJoinRequest::class,
            'chatBoost' => ChatBoostUpdated::class,
            'removedChatBoost' => ChatBoostRemoved::class,
            'businessConnection' => BusinessConnection::class,
            'businessMessage' => Message::class,
            'editedBusinessMessage' => EditedMessage::class,
            'deletedBusinessMessages' => BusinessMessagesDeleted::class,
            'managedBot' => ManagedBotUpdated::class,
            'guestMessage' => SentGuestMessage::class,
            'subscription' => BotSubscriptionUpdated::class,
            'stoppedMessageGeneration' => MessageGenerationStopped::class,
            'widgetQuery' => WidgetQuery::class,
            'sharedWidgetQuery' => SharedWidgetQuery::class,
        ];
    }

    /**
     * Get the update type based on the set properties
     *
     * @return string|null
     */
    public function getUpdateType(): ?string
    {
        $types = array_keys($this->subEntities());
        foreach ($types as $type) {
            if ($this->getAttribute($type)) {
                return $type;
            }
        }

        return null;
    }

    /**
     * Get update content
     *
     * @return Entity|null
     */
    public function getUpdateContent(): ?Entity
    {
        if ($update_type = $this->getUpdateType()) {
            $content = $this->__get($update_type);

            return $content instanceof Entity ? $content : null;
        }

        return null;
    }
}
