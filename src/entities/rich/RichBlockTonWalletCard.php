<?php

namespace onix\telegram\entities\rich;

/**
 * A TON wallet card block.
 *
 * @link https://core.telegram.org/bots/api#richblocktonwalletcard
 */
class RichBlockTonWalletCard extends RichBlock
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $config['type'] = 'ton_wallet_card';
        parent::__construct($config);
    }
}
