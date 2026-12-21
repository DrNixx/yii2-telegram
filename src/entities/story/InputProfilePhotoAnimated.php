<?php

namespace onix\telegram\entities\story;

/**
 * An animated profile photo.
 *
 * @link https://core.telegram.org/bots/api#inputprofilephotoanimated
 *
 * @property-read string $type Type of the profile photo, always "animated"
 * @property-read string $animation The animated profile photo. Profile photos can't be reused and can only be
 * uploaded as a new file
 * @property-read int|null $mainFrameTimestamp Optional. Timestamp in seconds of the frame that will be used as
 * the static profile photo
 */
class InputProfilePhotoAnimated extends InputProfilePhoto
{
    public function attributes(): array
    {
        return ['type', 'animation', 'mainFrameTimestamp'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'animated';
        parent::__construct($config);
    }
}
