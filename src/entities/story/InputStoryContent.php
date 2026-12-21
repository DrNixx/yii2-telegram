<?php

namespace onix\telegram\entities\story;

use onix\telegram\entities\Entity;

/**
 * This object describes the content of a story to post. Currently, it can be one of:
 * - {@see InputStoryContentPhoto InputStoryContentPhoto}
 * - {@see InputStoryContentVideo InputStoryContentVideo}
 *
 * @link https://core.telegram.org/bots/api#inputstorycontent
 *
 * @property-read string $type Type of the content, must be "photo" or "video"
 */
abstract class InputStoryContent extends Entity
{
    public function attributes(): array
    {
        return ['type'];
    }
}
