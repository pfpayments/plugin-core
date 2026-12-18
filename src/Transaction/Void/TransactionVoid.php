<?php

declare(strict_types=1);

namespace PostFinanceCheckout\PluginCore\Transaction\Void;

use PostFinanceCheckout\PluginCore\Charge\Attempt\Label;
use PostFinanceCheckout\PluginCore\Localization\LocalizedString;
use PostFinanceCheckout\PluginCore\SharedKernel\JsonStringableTrait;

/**
 * Domain object representing a Transaction Void.
 *
 * This is a pure PHP object with no SDK dependencies.
 */
class TransactionVoid
{
    use JsonStringableTrait;

    /**
     * @var LocalizedString|null The localized failure reason from the API.
     */
    public ?LocalizedString $failureReason = null;

    /**
     * @var int The void ID.
     */
    public int $id;

    /**
     * @var list<Label> The labels reported for this void, in the order the
     *      API returned them.
     */
    public array $labels = [];

    /**
     * @var int The ID of the voided transaction.
     */
    public int $linkedTransactionId;

    /**
     * @var State The void state.
     */
    public State $state;
}
