<?php

namespace onix\telegram\entities\chatMember;

use onix\telegram\entities\User;

/**
 * @link https://core.telegram.org/bots/api#chatmember
 *
 * @property-read string $status The member's status in the chat
 * @property-read User $user   Information about the user
 */
interface IChatMember
{
}
