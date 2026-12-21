<?php

namespace onix\telegram\entities;

use onix\telegram\entities\business\BusinessConnection;
use onix\telegram\entities\chatMember\ChatMember;
use onix\telegram\entities\chatMember\Factory as ChatMemberFactory;
use onix\telegram\entities\chatShareTheme\ChatShareThemeBackdrop;
use onix\telegram\entities\games\GameHighScore;
use onix\telegram\entities\guest\SentGuestMessage;
use onix\telegram\entities\gifts\Gifts;
use onix\telegram\entities\gifts\OwnedGifts;
use onix\telegram\entities\gifts\UniqueGift;
use onix\telegram\entities\managedBot\BotAccessSettings;
use onix\telegram\entities\managedBot\PreparedKeyboardButton;
use onix\telegram\entities\payments\StarAmount;
use onix\telegram\entities\payments\StarTransactions;

/**
 * Class ServerResponse
 *
 * @link https://core.telegram.org/bots/api#making-requests
 *
 * @property-read bool $ok If the request was successful
 * @property-read mixed $result The result of the query
 * @property-read int $errorCode Error code of the unsuccessful request
 * @property-read string $description Human-readable description of the result / unsuccessful request
 */
class ServerResponse extends Entity
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['ok', 'result', 'errorCode', 'description'];
    }

    /**
     * ServerResponse constructor.
     *
     * @param array<string, mixed> $config
     */
    public function __construct(array $config)
    {
        $is_ok  = isset($config['ok']) ? (bool) $config['ok'] : false;
        $result = isset($config['result']) ? $config['result'] : null;

        if ($is_ok && is_array($result)) {
            if ($this->isAssoc($result)) {
                $config['result'] = $this->createResultObject($result);
            } else {
                $config['result'] = $this->createResultObjects($result);
            }
        }

        parent::__construct($config);
    }

    /**
     * Check if array is associative
     *
     * @link https://stackoverflow.com/a/4254008
     *
     * @param array<int|string, mixed> $array
     *
     * @return bool
     */
    protected function isAssoc(array $array)
    {
        return count(array_filter(array_keys($array), 'is_string')) > 0;
    }

    /**
     * If response is ok
     *
     * @return bool
     */
    public function isOk()
    {
        return (bool) $this->ok;
    }

    /**
     * Print error
     *
     * @see https://secure.php.net/manual/en/function.print-r.php
     *
     * @param bool $return
     *
     * @return bool|string
     */
    public function printError($return = false)
    {
        $error = sprintf('Error N: %s, Description: %s', $this->errorCode, $this->description);

        if ($return) {
            return $error;
        }

        echo $error;

        return true;
    }

    /**
     * Create and return the object of the received result
     *
     * @param array<string, mixed> $result
     *
     * BotDescription|BotName|BotShortDescription|Chat|ChatAdministratorRights|ChatMember|File|Message|MenuButton|Poll|SentWebAppMessage|StickerSet|User|UserProfilePhotos|WebhookInfo
     * @return Chat|ChatMember|File|Message|Poll|StickerSet|User|UserProfilePhotos|WebhookInfo|Entity
     * @noinspection PhpReturnDocTypeMismatchInspection
     */
    private function createResultObject(array $result)
    {
        $action = $this->telegram->request->getCurrentAction();

        $result_object_types = [
            'getWebhookInfo'                  => WebhookInfo::class,
            'getMe'                           => BotFullInfo::class,
            'getUserProfilePhotos'            => UserProfilePhotos::class,
            'getFile'                         => File::class,
            'getChat'                         => ChatFullInfo::class,
            'getChatMember'                   => ChatMemberFactory::class,
            //'getMyName'                       => BotName::class,
            //'getMyDescription'                => BotDescription::class,
            //'getMyShortDescription'           => BotShortDescription::class,
            //'getChatMenuButton'               => MenuButtonFactory::class,
            //'getMyDefaultAdministratorRights' => ChatAdministratorRights::class,
            'getStickerSet'                   => StickerSet::class,
            'stopPoll'                        => Poll::class,
            'savePreparedInlineMessage'      => PreparedInlineMessage::class,
            'getAvailableGifts'              => Gifts::class,
            'getUserGifts'                   => OwnedGifts::class,
            'getChatGifts'                   => OwnedGifts::class,
            'getStarTransactions'            => StarTransactions::class,
            'getMyStarBalance'               => StarAmount::class,
            'postStory'                      => Story::class,
            'editStory'                      => Story::class,
            'repostStory'                    => Story::class,
            'getUserProfileAudios'           => UserProfileAudios::class,
            'getBusinessConnection'          => BusinessConnection::class,
            'getBusinessAccountStarBalance'  => StarAmount::class,
            'getBusinessAccountGifts'        => OwnedGifts::class,
            'getUniqueGift'                  => UniqueGift::class,
            'savePreparedKeyboardButton'     => PreparedKeyboardButton::class,
            'answerGuestQuery'               => SentGuestMessage::class,
            'getManagedBotAccessSettings'    => BotAccessSettings::class,
            //'answerWebAppQuery'               => SentWebAppMessage::class,
        ];

        $object_class = $result_object_types[$action] ?? Message::class;
        return Factory::resolveEntityClass($object_class, $result);
    }

    /**
     * Create and return the objects array of the received result
     *
     * @param array<int, array<string, mixed>> $results
     * @return Entity[]
     */
    private function createResultObjects(array $results)
    {
        $objects = [];
        $action  = $this->telegram->request->getCurrentAction();

        $result_object_types = [
            'getUpdates'                => Update::class,
            'getChatAdministrators'     => ChatMemberFactory::class,
            'getForumTopicIconStickers' => Sticker::class,
            'getMyCommands'             => BotCommand::class,
            'getCustomEmojiStickers'    => Sticker::class,
            'getGameHighScores'         => GameHighScore::class,
            'sendMediaGroup'            => Message::class,
            'getUserPersonalChatMessages'    => Message::class,
            'getChatShareThemeBackdrops'     => ChatShareThemeBackdrop::class,
        ];

        $object_class = $result_object_types[$action] ?? Update::class;
        foreach ($results as $result) {
            $objects[] = Factory::resolveEntityClass($object_class, $result);
        }

        return $objects;
    }
}
