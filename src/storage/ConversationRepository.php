<?php

namespace onix\telegram\storage;

use onix\telegram\exceptions\TelegramException;
use onix\telegram\models\Conversation as ConversationRepo;

class ConversationRepository
{
    use StorageHelpers;

    /**
     * @param int $user_id
     * @param int $chat_id
     *
     * @return ConversationRepo|null
     */
    public function conversationSelect(int $user_id, int $chat_id): ?ConversationRepo
    {
        //Select an active conversation
        return ConversationRepo::findOne([
            'status' => 'active',
            'userId' => $user_id,
            'chatId' => $chat_id
        ]);
    }

    /**
     * @param int $user_id
     * @param int $chat_id
     * @param string $command
     *
     * @return bool
     *
     * @throws \Exception
     */
    public function conversationInsert(int $user_id, int $chat_id, string $command): bool
    {
        $repo = new ConversationRepo([
            'userId' => $user_id,
            'chatId' => $chat_id,
            'status' => 'active',
            'command' => $command,
            'notes' => '[]'
        ]);

        if (!$repo->insert()) {
            \Yii::warning(['Insert conversation error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('Insert conversation error', $repo));
        }

        return true;
    }
}
