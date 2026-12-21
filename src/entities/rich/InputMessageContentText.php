<?php

namespace onix\telegram\entities\rich;

use onix\telegram\entities\MessageEntity;

/**
 * Rich message content represented by text.
 *
 * @link https://core.telegram.org/bots/api#inputmessagecontenttext
 *
 * @property-read string $type Type of the content, always "text"
 * @property-read string $text Text of the message
 * @property-read MessageEntity[]|null $entities Optional. Special entities that appear in the text
 */
class InputMessageContentText extends InputMessageContent
{
    public function attributes(): array
    {
        return ['type', 'text', 'entities'];
    }

    protected function subEntities(): array
    {
        return ['entities' => [MessageEntity::class]];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'text';
        parent::__construct($config);
    }
}
