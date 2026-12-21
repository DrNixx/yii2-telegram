<?php

namespace onix\telegram\entities\inputMedia;

/**
 * Represents a location to be sent as media in a poll.
 *
 * @link https://core.telegram.org/bots/api#inputmedialocation
 *
 * @property float $latitude Latitude of the location
 * @property float $longitude Longitude of the location
 * @property float|null $horizontalAccuracy Optional. Radius of uncertainty for the location, in meters
 */
class InputMediaLocation extends InputEntity
{
    public function attributes(): array
    {
        return ['type', 'media', 'latitude', 'longitude', 'horizontalAccuracy'];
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
