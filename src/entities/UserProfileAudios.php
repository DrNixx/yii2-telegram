<?php

namespace onix\telegram\entities;

/**
 * This object represents a list of a user's profile audios.
 *
 * @link https://core.telegram.org/bots/api#userprofileaudios
 *
 * @property-read int $totalCount Total number of profile audios
 * @property-read Audio[] $audios The user's profile audios
 */
class UserProfileAudios extends Entity
{
    public function attributes(): array
    {
        return ['totalCount', 'audios'];
    }

    protected function subEntities(): array
    {
        return ['audios' => [Audio::class]];
    }
}
