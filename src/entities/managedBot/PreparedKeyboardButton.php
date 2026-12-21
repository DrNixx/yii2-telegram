<?php

namespace onix\telegram\entities\managedBot;

use onix\telegram\entities\Entity;

/**
 * Describes a keyboard button to be used by a user of a Mini App.
 *
 * @link https://core.telegram.org/bots/api#preparedkeyboardbutton
 *
 * @property-read string $id Unique identifier of the prepared button
 */
class PreparedKeyboardButton extends Entity
{
    public function attributes(): array
    {
        return ['id'];
    }
}
