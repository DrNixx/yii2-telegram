<?php

namespace onix\telegram\entities;

/**
 * Describes a disabled button.
 *
 * @link https://core.telegram.org/bots/api#disabledbutton
 *
 * @property-read string|null $text Optional. Text of the disabled button
 */
class DisabledButton extends Entity
{
    public function attributes(): array
    {
        return ['text'];
    }
}
