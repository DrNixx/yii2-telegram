<?php

namespace onix\telegram\entities\inputMedia;

use yii\helpers\ArrayHelper;

/**
 * Represents a sticker to be sent as media in a poll.
 *
 * @link https://core.telegram.org/bots/api#inputmediasticker
 *
 * @property string|null $emoji Optional. Emoji associated with the sticker
 */
class InputMediaSticker extends InputEntity
{
    public function attributes(): array
    {
        return ArrayHelper::merge(parent::attributes(), ['emoji']);
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'sticker';
        parent::__construct($config);
    }
}
