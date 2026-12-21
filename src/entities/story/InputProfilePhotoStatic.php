<?php

namespace onix\telegram\entities\story;

/**
 * A static profile photo.
 *
 * @link https://core.telegram.org/bots/api#inputprofilephotostatic
 *
 * @property-read string $type Type of the profile photo, always "static"
 * @property-read string $photo The static profile photo. Profile photos can't be reused and can only be uploaded
 * as a new file
 */
class InputProfilePhotoStatic extends InputProfilePhoto
{
    public function attributes(): array
    {
        return ['type', 'photo'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'static';
        parent::__construct($config);
    }
}
