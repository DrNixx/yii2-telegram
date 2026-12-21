<?php

namespace onix\telegram\entities;

/**
 * Describes the physical address of a location.
 *
 * @link https://core.telegram.org/bots/api#locationaddress
 *
 * @property-read string $countryCode The two-letter ISO 3166-1 alpha-2 country code of the country where the
 * location is located
 * @property-read string|null $state Optional. State, county, province, or region
 * @property-read string|null $city Optional. City or town
 * @property-read string|null $streetAddress Optional. Street, building, or apartment number
 */
class LocationAddress extends Entity
{
    public function attributes(): array
    {
        return ['countryCode', 'state', 'city', 'streetAddress'];
    }
}
