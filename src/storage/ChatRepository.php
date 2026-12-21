<?php

namespace onix\telegram\storage;

use onix\telegram\entities\Chat;
use onix\telegram\entities\User;
use onix\telegram\exceptions\TelegramException;
use onix\telegram\models\Chat as ChatRepo;
use onix\telegram\models\User as TelegramUserRepo;
use onix\telegram\models\UserChat as UserChatRepo;
use yii\helpers\ArrayHelper;

class ChatRepository
{
    use StorageHelpers;

    /**
     * Insert users and save their connection to chats
     *
     * @param User $user
     * @param Chat|null $chat
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     */
    public function userUpsert(User $user, ?Chat $chat = null): bool
    {
        $repo = TelegramUserRepo::findOne(['_id' => $user->id]);
        if ($repo === null) {
            $repo = new TelegramUserRepo(['_id' => $user->id]);
        }

        $repo->assign($user);

        if (!$repo->save()) {
            \Yii::warning(['User save error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('User save error', $repo));
        }

        // Also insert the relationship to the chat into the user_chat table
        if ($chat) {
            $userChatRepo = UserChatRepo::findOne(['userId' => $user->id, 'chatId' => $chat->id]);
            if ($userChatRepo === null) {
                $userChatRepo = new UserChatRepo([
                    'userId' => $user->id,
                    'chatId' => $chat->id
                ]);

                if (!$userChatRepo->save()) {
                    \Yii::warning(['User chat save error', $userChatRepo->errors], 'telegram');
                    throw new TelegramException(self::getRepoError('User chat save error', $userChatRepo));
                }
            }
        }

        return true;
    }

    /**
     * Select Groups, Supergroups, Channels and/or single user Chats (also by ID or text)
     *
     * @param array<string, mixed> $select_chats_params
     *
     * @return ChatRepo[]|bool
     */
    public function chatSearch(array $select_chats_params): array|bool
    {
        // Set defaults for omitted values.
        $select = ArrayHelper::merge([
            'groups' => true,
            'supergroups' => true,
            'channels' => true,
            'users' => true,
            'date_from' => null,
            'date_to' => null,
            'chat_id' => null,
            'text' => null,
            'language' => null,
        ], $select_chats_params);

        $chat_types = [];

        if ($select['groups']) {
            $chat_types[] = 'group';
        }

        if ($select['supergroups']) {
            $chat_types[] = 'supergroup';
        }

        if ($select['channels']) {
            $chat_types[] = 'channel';
        }

        if ($select['users']) {
            $chat_types[] = 'private';
        }

        if ($chat_types === []) {
            return false;
        }

        $query = ChatRepo::find();

        if (count($chat_types) === 1) {
            $query->andWhere(['type' => $chat_types[0]]);
        } else {
            $query->andWhere(['type' => $chat_types]);
        }

        if ($select['date_from'] !== null) {
            $query->andWhere(['>=', 'updated_at', $select['date_from']]);
        }

        if ($select['date_to'] !== null) {
            $query->andWhere(['<=', 'updated_at', $select['date_to']]);
        }

        if ($select['chat_id'] !== null) {
            $query->andWhere(['_id' => $select['chat_id']]);
        }

        if ($select['text'] !== null) {
            $text = (string) $select['text'];
            $conditions = [['like', 'title', $text]];
            if ($select['users']) {
                $conditions[] = ['like', 'username', $text];
                $conditions[] = ['like', 'firstName', $text];
                $conditions[] = ['like', 'lastName', $text];
            }
            $query->andWhere(array_merge(['or'], $conditions));
        }

        $result = [];
        foreach ($query->all() as $model) {
            if ($model instanceof ChatRepo) {
                $result[] = $model;
            }
        }

        return $result;
    }

    /**
     * Insert chat
     *
     * @param Chat $chat
     * @param int|string|null $migrate_to_chat_id
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     */
    public function chatInsert(Chat $chat, int|string|null $migrate_to_chat_id = null): bool
    {
        $chat_id = $chat->id;
        $old_id = null;
        $chat_type = $chat->type;

        if ($migrate_to_chat_id !== null) {
            $chat_type = 'supergroup';
            $old_id = $chat_id;
            $chat_id = $migrate_to_chat_id;
        }

        $repo = ChatRepo::findOne(['_id' => $chat_id]);
        if ($repo === null) {
            $repo = new ChatRepo(['_id' => $chat_id]);
        }

        $repo->assign($chat);
        $repo->type = $chat_type;
        $repo->oldId = $old_id;

        if (!$repo->save()) {
            \Yii::warning(['Chat save error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('User chat save error', $repo));
        }

        return true;
    }
}
