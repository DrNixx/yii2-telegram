<?php

namespace onix\telegram\entities\inputMedia;

/**
 * This object describes the paid media to be sent. Currently, it can be one of:
 * - {@see InputPaidMediaPhoto InputPaidMediaPhoto}
 * - {@see InputPaidMediaVideo InputPaidMediaVideo}
 *
 * @link https://core.telegram.org/bots/api#inputpaidmedia
 */
abstract class InputPaidMedia extends InputEntity
{
}
