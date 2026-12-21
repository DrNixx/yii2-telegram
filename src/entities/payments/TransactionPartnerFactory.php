<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

class TransactionPartnerFactory extends \onix\telegram\entities\Factory
{
    /**
     * @param array<string, mixed> $data
     */
    public static function make(array $data, string $bot_username): Entity
    {
        $type = [
            'user' => TransactionPartnerUser::class,
            'fragment' => TransactionPartnerFragment::class,
            'affiliate_program' => TransactionPartnerAffiliateProgram::class,
            'chat' => TransactionPartnerChat::class,
            'other' => TransactionPartnerOther::class,
        ];

        if (!isset($type[$data['type'] ?? ''])) {
            return new class ($data) extends TransactionPartner {
            };
        }

        $class = $type[$data['type']];
        return new $class($data);
    }
}
