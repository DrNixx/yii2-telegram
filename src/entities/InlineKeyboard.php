<?php

namespace onix\telegram\entities;

/**
 * Class InlineKeyboard
 *
 * @link https://core.telegram.org/bots/api#inlinekeyboardmarkup
 *
 * @property-read InlineKeyboardButton[][] $inlineKeyboard Array of button rows, each represented by an Array
 * @property-read bool $forceReply Optional. Shows reply interface to the user
 */
class InlineKeyboard extends Keyboard
{
    /**
     * @inheritDoc
     */
    public function attributes(): array
    {
        return ['resizeKeyboard', 'oneTimeKeyboard', 'selective', 'keyboard', 'inlineKeyboard', 'forceReply'];
    }
}
