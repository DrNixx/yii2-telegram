<?php

namespace onix\telegram\entities\payments;

use onix\telegram\entities\Entity;

/**
 * This object describes the source of a transaction, or its recipient for outgoing transaction requests.
 * Currently, it can be one of:
 * - {@see TransactionPartnerUser TransactionPartnerUser}
 * - {@see TransactionPartnerFragment TransactionPartnerFragment}
 * - {@see TransactionPartnerAffiliateProgram TransactionPartnerAffiliateProgram}
 * - {@see TransactionPartnerOther TransactionPartnerOther}
 * - {@see TransactionPartnerChat TransactionPartnerChat}
 *
 * @link https://core.telegram.org/bots/api#transactionpartner
 *
 * @property-read string $type Type of the transaction partner
 */
abstract class TransactionPartner extends Entity
{
}
