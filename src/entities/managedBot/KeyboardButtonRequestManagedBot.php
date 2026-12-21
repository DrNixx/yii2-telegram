<?php

namespace onix\telegram\entities\managedBot;

use onix\telegram\entities\Entity;

/**
 * This object defines the criteria used to request a suitable managed bot.
 *
 * @link https://core.telegram.org/bots/api#keyboardbuttonrequestmanagedbot
 *
 * @property-read int $buttonId Signed 32-bit identifier of the request
 * @property-read string|null $suggestedName Optional. Suggested name for the managed bot
 * @property-read string|null $suggestedUsername Optional. Suggested username for the managed bot
 */
class KeyboardButtonRequestManagedBot extends Entity
{
    public function attributes(): array
    {
        return ['buttonId', 'suggestedName', 'suggestedUsername'];
    }
}
