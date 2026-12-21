<?php

namespace onix\telegram\entities\inputMedia;

interface InputMedia
{
    public function getMedia(): mixed;

    public function getThumb(): mixed;
}
