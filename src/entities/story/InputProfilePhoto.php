<?php

namespace onix\telegram\entities\story;

use onix\telegram\entities\Entity;

/**
 * This object describes a profile photo to set. Currently, it can be one of:
 * - {@see InputProfilePhotoStatic InputProfilePhotoStatic}
 * - {@see InputProfilePhotoAnimated InputProfilePhotoAnimated}
 *
 * @link https://core.telegram.org/bots/api#inputprofilephoto
 *
 * @property-read string $type Type of the profile photo, must be one of "static", "animated"
 */
abstract class InputProfilePhoto extends Entity
{
    public function attributes(): array
    {
        return ['type'];
    }
}
