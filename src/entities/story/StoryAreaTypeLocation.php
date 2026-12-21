<?php

namespace onix\telegram\entities\story;

use onix\telegram\entities\LocationAddress;

/**
 * Describes a story area pointing to a location. Currently, a story can have up to 10 location areas.
 *
 * @link https://core.telegram.org/bots/api#storyareatypelocation
 *
 * @property-read string $type Type of the area, always "location"
 * @property-read float $latitude Location latitude in degrees
 * @property-read float $longitude Location longitude in degrees
 * @property-read LocationAddress|null $address Optional. Address of the location
 */
class StoryAreaTypeLocation extends StoryAreaType
{
    public function attributes(): array
    {
        return ['type', 'latitude', 'longitude', 'address'];
    }

    protected function subEntities(): array
    {
        return ['address' => LocationAddress::class];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'location';
        parent::__construct($config);
    }
}
