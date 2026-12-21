<?php

namespace onix\telegram\entities\inputMedia;

/**
 * Represents a venue to be sent as media in a poll.
 *
 * @link https://core.telegram.org/bots/api#inputmediavenue
 *
 * @property float $latitude Latitude of the venue
 * @property float $longitude Longitude of the venue
 * @property string $title Name of the venue
 * @property string $address Address of the venue
 */
class InputMediaVenue extends InputEntity
{
    public function attributes(): array
    {
        return ['type', 'media', 'latitude', 'longitude', 'title', 'address'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'venue';
        parent::__construct($config);
    }
}
