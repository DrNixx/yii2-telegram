<?php

namespace onix\telegram;

use onix\telegram\entities\ServerResponse;
use yii\base\Event;

/**
 * Event raised after a successful or failed request has been sent.
 *
 * Carries the ServerResponse produced by Request::send(). A typed property
 * is used because yii\base\Component::trigger() overwrites Event::$data with
 * the data bound to each handler, which would null out the response.
 */
final class AfterSendEvent extends Event
{
    public ?ServerResponse $response = null;
}
