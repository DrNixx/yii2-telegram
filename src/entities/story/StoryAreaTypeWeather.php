<?php

namespace onix\telegram\entities\story;

/**
 * Describes a story area containing weather information. Currently, a story can have up to 3 weather areas.
 *
 * @link https://core.telegram.org/bots/api#storyareatypeweather
 *
 * @property-read string $type Type of the area, always "weather"
 * @property-read float $temperature Temperature in degree Celsius
 * @property-read string $emoji A Unicode emoji showing the weather
 */
class StoryAreaTypeWeather extends StoryAreaType
{
    public function attributes(): array
    {
        return ['type', 'temperature', 'emoji'];
    }

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'weather';
        parent::__construct($config);
    }
}
