<?php

namespace onix\telegram\storage;

use onix\telegram\entities\Poll;
use onix\telegram\exceptions\TelegramException;
use onix\telegram\models\Poll as PollRepo;

class PollRepository
{
    use StorageHelpers;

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
}
