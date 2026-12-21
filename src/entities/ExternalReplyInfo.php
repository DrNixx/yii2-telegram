<?php

namespace onix\telegram\entities;

use onix\telegram\entities\checklist\Checklist;
use onix\telegram\entities\checklist\ChecklistTasksAdded;
use onix\telegram\entities\checklist\ChecklistTasksDone;
use onix\telegram\entities\directMessages\DirectMessagesTopic;
use onix\telegram\entities\games\Game;
use onix\telegram\entities\giveaway\Giveaway;
use onix\telegram\entities\giveaway\GiveawayWinners;
use onix\telegram\entities\messageOrigin\Factory as MessageOriginFactory;
use onix\telegram\entities\messageOrigin\MessageOrigin;
use onix\telegram\entities\payments\Invoice;
use onix\telegram\entities\payments\PaidMediaInfo;
use onix\telegram\entities\payments\SuccessfulPayment;
use onix\telegram\entities\Story;

/**
 * Contains information about the message that this message is a reply to.
 *
 * @link https://core.telegram.org/bots/api#externalreplyinfo
 *
 * @property-read MessageOrigin $origin Origin of the message replied to
 * @property-read Chat|null $chat Optional. Chat the original message belongs to
 * @property-read int|null $messageId Optional. Unique message identifier inside the chat
 * @property-read LinkPreviewOptions|null $linkPreviewOptions Optional. Options used for link preview generation for
 * the original message
 * @property-read Animation|null $animation Optional. Message is an animation
 * @property-read Audio|null $audio Optional. Message is an audio file
 * @property-read Document|null $document Optional. Message is a general file
 * @property-read PaidMediaInfo|null $paidMedia Optional. Message contains paid media
 * @property-read PhotoSize[]|null $photo Optional. Message is a photo
 * @property-read Sticker|null $sticker Optional. Message is a sticker
 * @property-read Story|null $story Optional. Message is a forwarded story
 * @property-read Video|null $video Optional. Message is a video
 * @property-read LivePhoto|null $livePhoto Optional. Message is a live photo
 * @property-read VideoNote|null $videoNote Optional. Message is a video note
 * @property-read Voice|null $voice Optional. Message is a voice message
 * @property-read Game|null $game Optional. Message is a game
 * @property-read Giveaway|null $giveaway Optional. Message is a scheduled giveaway
 * @property-read GiveawayWinners|null $giveawayWinners Optional. A giveaway with public winners was completed
 * @property-read Invoice|null $invoice Optional. Message is an invoice for a payment
 * @property-read SuccessfulPayment|null $successfulPayment Optional. Message is a service message about a successful
 * payment
 * @property-read Checklist|null $checklist Optional. Message is a checklist
 * @property-read ChecklistTasksDone|null $checklistTasksDone Optional. Service message: tasks in a checklist were
 * marked as done or not done
 * @property-read ChecklistTasksAdded|null $checklistTasksAdded Optional. Service message: tasks were added to
 * a checklist
 * @property-read DirectMessagesTopic|null $directMessagesTopic Optional. Information about the direct messages chat
 * topic of the replied message
 */
class ExternalReplyInfo extends Entity
{
    public function attributes(): array
    {
        return [
            'origin',
            'chat',
            'messageId',
            'linkPreviewOptions',
            'animation',
            'audio',
            'document',
            'paidMedia',
            'photo',
            'sticker',
            'story',
            'video',
            'livePhoto',
            'videoNote',
            'voice',
            'game',
            'giveaway',
            'giveawayWinners',
            'invoice',
            'successfulPayment',
            'checklist',
            'checklistTasksDone',
            'checklistTasksAdded',
            'directMessagesTopic',
        ];
    }

    protected function subEntities(): array
    {
        return [
            'origin' => MessageOriginFactory::class,
            'chat' => Chat::class,
            'linkPreviewOptions' => LinkPreviewOptions::class,
            'animation' => Animation::class,
            'audio' => Audio::class,
            'document' => Document::class,
            'paidMedia' => PaidMediaInfo::class,
            'photo' => [PhotoSize::class],
            'sticker' => Sticker::class,
            'story' => Story::class,
            'video' => Video::class,
            'livePhoto' => LivePhoto::class,
            'videoNote' => VideoNote::class,
            'voice' => Voice::class,
            'game' => Game::class,
            'giveaway' => Giveaway::class,
            'giveawayWinners' => GiveawayWinners::class,
            'invoice' => Invoice::class,
            'successfulPayment' => SuccessfulPayment::class,
            'checklist' => Checklist::class,
            'checklistTasksDone' => ChecklistTasksDone::class,
            'checklistTasksAdded' => ChecklistTasksAdded::class,
            'directMessagesTopic' => DirectMessagesTopic::class,
        ];
    }
}
