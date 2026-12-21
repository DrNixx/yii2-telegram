<?php

namespace onix\telegram\entities\managedBot;

use onix\telegram\entities\Entity;

/**
 * Describes the access settings of a managed bot.
 *
 * @link https://core.telegram.org/bots/api#botaccesssettings
 *
 * @property-read bool $isEnabled Optional. True, if access is enabled
 */
class BotAccessSettings extends Entity
{
    public function attributes(): array
    {
        return ['isEnabled'];
    }
}
