<?php

namespace onix\telegram\entities\chatMember;

use yii\helpers\ArrayHelper;

/**
 * Class ChatMemberMember
 *
 * @link https://core.telegram.org/bots/api#chatmembermember
 *
 * @property-read string|null $tag Optional. Tag of the member
 */
class ChatMemberMember extends ChatMember
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ArrayHelper::merge(parent::attributes(), ['tag']);
    }
}
