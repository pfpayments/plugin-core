<?php

declare(strict_types=1);

namespace PostFinanceCheckout\PluginCore\Refund;

use PostFinanceCheckout\PluginCore\Charge\Attempt\Label;
use PostFinanceCheckout\PluginCore\GlobalData\Currency\CurrencyCode;
use PostFinanceCheckout\PluginCore\LineItem\LineItemCollection;
use PostFinanceCheckout\PluginCore\Localization\LocalizedString;
use PostFinanceCheckout\PluginCore\Refund\Exception\RefundException;
use PostFinanceCheckout\PluginCore\SharedKernel\JsonStringableTrait;

/**
 * Domain entity representing a Refund.
 */
class Refund
{
    use JsonStringableTrait;

    /**
     * @var float
     */
    public float $amount;

    /**
     * @var \DateTimeImmutable|null The date/time when the refund was created.
     */
    public ?\DateTimeImmutable $createdOn = null;

    /**
     * @var CurrencyCode|null The currency of the amount: the
     *      currency the transaction was charged in. Null if the API did not report it.
     */
    public ?CurrencyCode $currency = null;

    /**
     * @var string
     */
    public string $externalId;

    /**
     * @var \DateTimeImmutable|null The date/time when the refund failed.
     */
    public ?\DateTimeImmutable $failedOn = null;

    /**
     * @var LocalizedString|null The localized failure reason from the API.
     */
    public ?LocalizedString $failureReason = null;

    /**
     * @var int
     */
    public int $id;

    /**
     * @var list<Label> The labels reported for this refund, in the order the API
     *      returned them.
     */
    public array $labels = [];

    /**
     * @var LineItemCollection|null The line items included in the refund,
     *      representing the reductions that were applied.
     */
    public ?LineItemCollection $lineItems = null;

    /**
     * @var LineItemCollection|null The line items of the original transaction,
     *      adjusted to reflect all reductions applied so far — i.e. the
     *      post-refund cart state, which is what remains refundable.
     */
    public ?LineItemCollection $reducedLineItems = null;

    /**
     * @var State
     */
    public State $state;

    /**
     * @var int
     */
    public int $transactionId;

    /**
     * Whether this refund left nothing to refund on the transaction.
     *
     * True for a successful refund after which the line items left add up to zero, whether
     * it refunded everything at once or only what earlier refunds had left. What counts is
     * what was captured, so the order of a partially captured transaction can be fully
     * refunded too. False when the line items left were not reported.
     *
     * @throws RefundException If the API reported no currency.
     */
    public function isFullyRefunded(): bool
    {
        if ($this->state !== State::SUCCESSFUL || $this->reducedLineItems === null) {
            return false;
        }

        if ($this->currency === null) {
            throw new RefundException(
                "Refund {$this->id} reports no currency.",
                new LocalizedString("The refund has no currency."),
            );
        }

        return $this->reducedLineItems->getTotalIncludingTax($this->currency) == 0.0;
    }
}
