<?php

namespace onix\telegram\commands;

use onix\telegram\Conversation;
use onix\telegram\entities\Chat;
use onix\telegram\entities\Message;
use onix\telegram\entities\ServerResponse;
use onix\telegram\entities\User;
use onix\telegram\exceptions\TelegramException;
use yii\base\Exception as BaseException;
use yii\base\InvalidConfigException;

abstract class SystemCommand extends Command
{
    /**
     * @var bool Try to execute any deprecated system command.
     */
    public static $execute_deprecated = false;

    /**
     * @inheritdoc
     *
     * Set to empty string to disallow users calling system commands.
     */
    protected $usage = '';

    /**
     * @inheritdoc
     */
    protected $category = 'System';

    /**
     * A system command just executes
     *
     * Although system commands should just work and return a successful ServerResponse,
     * each system command can override this method to add custom functionality.
     *
     * @return ServerResponse
     */
    public function execute()
    {
        // System command, return empty ServerResponse by default
        return $this->request->emptyResponse();
    }

    /**
     * Method to execute any active conversation.
     *
     * @return ServerResponse|null
     * @throws TelegramException
     * @throws BaseException
     * @internal
     */
    protected function executeActiveConversation()
    {
        $message = $this->__get('message');
        if (!$message instanceof Message) {
            return null;
        }

        $user = $message->getAttribute('from');
        $chat = $message->getAttribute('chat');
        if (!$user instanceof User || !$chat instanceof Chat) {
            return null;
        }

        // If a conversation is busy, execute the conversation command after handling the message.
        $conversation = new Conversation(['user_id' => $user->id, 'chat_id' => $chat->id]);

        // Fetch conversation command if it exists and execute it.
        if ($conversation->exists() && ($command = $conversation->commandText)) {
            return $this->telegram->executeCommand($command);
        }

        return null;
    }

    /**
     * BC helper method to execute deprecated system commands.
     *
     * @return ServerResponse|null
     *
     * @throws TelegramException
     * @throws InvalidConfigException
     * @internal
     */
    protected function executeDeprecatedSystemCommand()
    {
        $message = $this->__get('message');
        if (!$message instanceof Message) {
            return null;
        }

        // List of service messages previously handled internally.
        $service_message_attributes = [
            'newchatmembers' => 'newChatMembers',
            'leftchatmember' => 'leftChatMember',
            'newchattitle' => 'newChatTitle',
            'newchatphoto' => 'newChatPhoto',
            'deletechatphoto' => 'deleteChatPhoto',
            'groupchatcreated' => 'groupChatCreated',
            'supergroupchatcreated' => 'supergroupChatCreated',
            'channelchatcreated' => 'channelChatCreated',
            'migratefromchatid' => 'migrateFromChatId',
            'migratetochatid' => 'migrateToChatId',
            'pinnedmessage' => 'pinnedMessage',
            'successfulpayment' => 'successfulPayment',
        ];

        foreach ($service_message_attributes as $command => $attribute) {
            // Let's check if this message is a service message.
            if ($message->getAttribute($attribute) === null) {
                continue;
            }

            // Make sure the command exists otherwise GenericCommand would be executed.
            if ($this->telegram->getCommandObject($command) === null) {
                break;
            }

            return $this->telegram->executeCommand($command);
        }

        return null;
    }
}
