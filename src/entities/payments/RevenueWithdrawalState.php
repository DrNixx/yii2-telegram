<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

/**
 * This object describes the state of a revenue withdrawal operation. Currently, it can be one of:
 * - {@see RevenueWithdrawalStatePending RevenueWithdrawalStatePending}
 * - {@see RevenueWithdrawalStateSucceeded RevenueWithdrawalStateSucceeded}
 * - {@see RevenueWithdrawalStateFailed RevenueWithdrawalStateFailed}
 *
 * @link https://core.telegram.org/bots/api#revenuewithdrawalstate
 *
 * @property-read string $type Type of the state
 */
abstract class RevenueWithdrawalState extends Entity
{
}
