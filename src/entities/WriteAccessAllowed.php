<?php

namespace onix\telegram\entities;

/**
 * Describes a service message about a change in the write access of the bot.
 *
 * @link https://core.telegram.org/bots/api#writeaccessallowed
 *
 * @property-read bool|null $fromRequest Optional. True, if the access was granted when the bot was added to the
 * attachment or side menu
 * @property-read string|null $webAppName Optional. The name of the Web App which was launched to grant the access
 * @property-read bool|null $fromAttachmentMenu Optional. True, if the access was granted when the bot was added to
 * the attachment menu
 * @property-read User|null $inviter Optional. The user who invited the bot
 */
class WriteAccessAllowed extends Entity
{
    public function attributes(): array
    {
        return ['fromRequest', 'webAppName', 'fromAttachmentMenu', 'inviter'];
    }

    protected function subEntities(): array
    {
        return ['inviter' => User::class];
    }
}
