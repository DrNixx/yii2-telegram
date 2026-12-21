<?php

namespace onix\telegram\entities;

/**
 * Describes the position of an area.
 *
 * @link https://core.telegram.org/bots/api#areaposition
 *
 * @property-read float $xPercentage The abscissa of the area's center, as a percentage of the media width
 * @property-read float $yPercentage The ordinate of the area's center, as a percentage of the media height
 * @property-read float $widthPercentage The width of the area's rectangle, as a percentage of the media width
 * @property-read float $heightPercentage The height of the area's rectangle, as a percentage of the media height
 * @property-read float $rotationAngle The clockwise rotation angle of the rectangle, in degrees; 0-360
 * @property-read float $cornerRadiusPercentage The radius of the rectangle corner, as a percentage
 */
class AreaPosition extends Entity
{
    public function attributes(): array
    {
        return [
            'xPercentage',
            'yPercentage',
            'widthPercentage',
            'heightPercentage',
            'rotationAngle',
            'cornerRadiusPercentage',
        ];
    }
}
