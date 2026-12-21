<?php

namespace onix\telegram\storage;

use onix\telegram\entities\Poll;
use onix\telegram\entities\PollAnswer;
use onix\telegram\entities\User;
use onix\telegram\exceptions\TelegramException;
use onix\telegram\models\Poll as PollRepo;
use onix\telegram\models\PollAnswer as PollAnswerRepo;

class PollRepository
{
    use StorageHelpers;

    private ChatRepository $_chats;

    public function __construct(?ChatRepository $chats = null)
    {
        $this->_chats = $chats ?? new ChatRepository();
    }

    /**
     * Insert poll request into database
     *
     * @param Poll $entity
     *
     * @return bool If the insert was successful
     *
     * @throws TelegramException
     */
    public function pollRequestInsert(Poll $entity): bool
    {
        $repo = PollRepo::findOne(['_id' => $entity->id]);
        if ($repo === null) {
            $repo = new PollRepo(['_id' => $entity->id]);
        }

        $repo->assign($entity);
        $repo->closeDate = self::getTimestamp($entity->closeDate);

        if (!$repo->save()) {
            \Yii::warning(['Poll save error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('Poll save error', $repo));
        }

        return true;
    }

    /**
     * Insert poll answer request into database
     *
     * @param PollAnswer $poll_answer
     *
     * @return object ID if the insert was successful
     *
     * @throws TelegramException
     */
    public function pollAnswerRequestInsert(PollAnswer $poll_answer): object
    {
        $user_id = null;
        $user = $poll_answer->__get('user');
        if ($user instanceof User) {
            $user_id = $user->id;
            $this->_chats->userUpsert($user);
        }

        $repo = PollAnswerRepo::findOne(['pollId' => $poll_answer->pollId, 'userId' => $user_id]);
        if ($repo === null) {
            $repo = new PollAnswerRepo(['pollId' => $poll_answer->pollId, 'userId' => $user_id]);
        }

        $repo->assign($poll_answer);

        if (!$repo->save()) {
            \Yii::warning(['Poll answer save error', $repo->errors], 'telegram');
            throw new TelegramException(self::getRepoError('Poll answer save error', $repo));
        }

        return $repo->_id;
    }
}
