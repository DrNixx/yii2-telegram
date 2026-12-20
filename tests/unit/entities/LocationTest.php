<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

namespace onix\telegram\tests\unit\entities;

use Codeception\Test\Unit;
use onix\telegram\entities\Location;

class LocationTest extends Unit
{
    private $_coordinates;

    public function setUp(): void
    {
        $this->_coordinates = [
            'longitude' => (float) mt_rand(10, 69),
            'latitude'  => (float) mt_rand(10, 48),
        ];
    }

    public function testBaseStageLocation()
    {
        $location = new Location($this->_coordinates);
        $this->assertInstanceOf(Location::class, $location);
    }

    public function testGetLongitude()
    {
        $location = new Location($this->_coordinates);
        $long     = $location->longitude;
        $this->assertIsFloat($long);
        $this->assertEquals($this->_coordinates['longitude'], $long);
    }

    public function testGetLatitude()
    {
        $location = new Location($this->_coordinates);
        $lat      = $location->latitude;
        $this->assertIsFloat($lat);
        $this->assertEquals($this->_coordinates['latitude'], $lat);
    }
}
