<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

/**
 * This object describes paid media. Currently, it can be one of:
 * - {@see PaidMediaPreview PaidMediaPreview}
 * - {@see PaidMediaPhoto PaidMediaPhoto}
 * - {@see PaidMediaVideo PaidMediaVideo}
 *
 * @link https://core.telegram.org/bots/api#paidmedia
 *
 * @property-read string $type Type of the paid media
 */
abstract class PaidMedia extends Entity
{
}
