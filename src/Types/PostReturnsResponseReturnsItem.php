<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;
use DFS\Core\Types\ArrayType;

class PostReturnsResponseReturnsItem extends JsonSerializableType
{
    /**
     * @var ?string $return Unique identifier to reference a specific return.
     */
    #[JsonProperty('return')]
    public ?string $return;

    /**
     * @var ?string $quote Quote identifier associated with the return, if any.
     */
    #[JsonProperty('quote')]
    public ?string $quote;

    /**
     * @var ?string $reference Reference code for the return.
     */
    #[JsonProperty('reference')]
    public ?string $reference;

    /**
     * @var ?bool $completed Indicates whether the return process has been completed.
     */
    #[JsonProperty('completed')]
    public ?bool $completed;

    /**
     * @var ?float $changed Timestamp indicating when the return was last changed.
     */
    #[JsonProperty('changed')]
    public ?float $changed;

    /**
     * @var ?float $changedValue Value representing when the return was changed.
     */
    #[JsonProperty('changedValue')]
    public ?float $changedValue;

    /**
     * @var ?float $changedInSeconds Timestamp in seconds indicating when the return was changed.
     */
    #[JsonProperty('changedInSeconds')]
    public ?float $changedInSeconds;

    /**
     * @var ?string $changedDisplay Formatted display date for when the return was changed.
     */
    #[JsonProperty('changedDisplay')]
    public ?string $changedDisplay;

    /**
     * @var ?DateTime $changedDisplayIso8601 ISO8601 formatted date for when the return was changed.
     */
    #[JsonProperty('changedDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $changedDisplayIso8601;

    /**
     * @var ?bool $live Indicates if the return is live.
     */
    #[JsonProperty('live')]
    public ?bool $live;

    /**
     * @var ?string $account Identifier for the account associated with the return.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?string $currency Currency of the return amount.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $payoutCurrency Currency in which the payout is made.
     */
    #[JsonProperty('payoutCurrency')]
    public ?string $payoutCurrency;

    /**
     * @var ?float $totalReturn Total return amount.
     */
    #[JsonProperty('totalReturn')]
    public ?float $totalReturn;

    /**
     * @var ?string $totalReturnDisplay Formatted display of the total return amount.
     */
    #[JsonProperty('totalReturnDisplay')]
    public ?string $totalReturnDisplay;

    /**
     * @var ?float $totalReturnInPayoutCurrency Total return amount in payout currency.
     */
    #[JsonProperty('totalReturnInPayoutCurrency')]
    public ?float $totalReturnInPayoutCurrency;

    /**
     * @var ?string $totalReturnInPayoutCurrencyDisplay Formatted display of the total return amount in payout currency.
     */
    #[JsonProperty('totalReturnInPayoutCurrencyDisplay')]
    public ?string $totalReturnInPayoutCurrencyDisplay;

    /**
     * @var ?float $tax Tax amount on the return.
     */
    #[JsonProperty('tax')]
    public ?float $tax;

    /**
     * @var ?string $taxDisplay Formatted display of the tax amount on the return.
     */
    #[JsonProperty('taxDisplay')]
    public ?string $taxDisplay;

    /**
     * @var ?float $taxInPayoutCurrency Tax amount in payout currency.
     */
    #[JsonProperty('taxInPayoutCurrency')]
    public ?float $taxInPayoutCurrency;

    /**
     * @var ?string $taxInPayoutCurrencyDisplay Formatted display of the tax amount in payout currency.
     */
    #[JsonProperty('taxInPayoutCurrencyDisplay')]
    public ?string $taxInPayoutCurrencyDisplay;

    /**
     * @var ?float $subtotal Subtotal amount of the return.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Formatted display of the subtotal amount.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $subtotalInPayoutCurrency Subtotal amount in payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrency')]
    public ?float $subtotalInPayoutCurrency;

    /**
     * @var ?string $subtotalInPayoutCurrencyDisplay Formatted display of the subtotal amount in payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrencyDisplay')]
    public ?string $subtotalInPayoutCurrencyDisplay;

    /**
     * @var ?float $totalRefundInPayoutCurrency Total refund amount in payout currency.
     */
    #[JsonProperty('totalRefundInPayoutCurrency')]
    public ?float $totalRefundInPayoutCurrency;

    /**
     * @var ?PostReturnsResponseReturnsItemPayment $payment Payment details associated with the return.
     */
    #[JsonProperty('payment')]
    public ?PostReturnsResponseReturnsItemPayment $payment;

    /**
     * @var ?string $reason Reason for the return.
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @var ?string $note Additional notes regarding the return.
     */
    #[JsonProperty('note')]
    public ?string $note;

    /**
     * @var ?string $type Type of the return.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $refundPerformerType Type of performer handling the refund.
     */
    #[JsonProperty('refundPerformerType')]
    public ?string $refundPerformerType;

    /**
     * @var ?string $refundSourceComponent Source component of the refund.
     */
    #[JsonProperty('refundSourceComponent')]
    public ?string $refundSourceComponent;

    /**
     * @var ?PostReturnsResponseReturnsItemOriginal $original Original order details associated with the return.
     */
    #[JsonProperty('original')]
    public ?PostReturnsResponseReturnsItemOriginal $original;

    /**
     * @var ?PostReturnsResponseReturnsItemCustomer $customer Customer details associated with the return.
     */
    #[JsonProperty('customer')]
    public ?PostReturnsResponseReturnsItemCustomer $customer;

    /**
     * @var ?array<PostReturnsResponseReturnsItemItemsItem> $items
     */
    #[JsonProperty('items'), ArrayType([PostReturnsResponseReturnsItemItemsItem::class])]
    public ?array $items;

    /**
     * @var ?string $refundPerformer Identifier of the performer handling the refund.
     */
    #[JsonProperty('refundPerformer')]
    public ?string $refundPerformer;

    /**
     * @var ?string $action Action taken for the refund.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result Result of the refund action.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @param array{
     *   return?: ?string,
     *   quote?: ?string,
     *   reference?: ?string,
     *   completed?: ?bool,
     *   changed?: ?float,
     *   changedValue?: ?float,
     *   changedInSeconds?: ?float,
     *   changedDisplay?: ?string,
     *   changedDisplayIso8601?: ?DateTime,
     *   live?: ?bool,
     *   account?: ?string,
     *   currency?: ?string,
     *   payoutCurrency?: ?string,
     *   totalReturn?: ?float,
     *   totalReturnDisplay?: ?string,
     *   totalReturnInPayoutCurrency?: ?float,
     *   totalReturnInPayoutCurrencyDisplay?: ?string,
     *   tax?: ?float,
     *   taxDisplay?: ?string,
     *   taxInPayoutCurrency?: ?float,
     *   taxInPayoutCurrencyDisplay?: ?string,
     *   subtotal?: ?float,
     *   subtotalDisplay?: ?string,
     *   subtotalInPayoutCurrency?: ?float,
     *   subtotalInPayoutCurrencyDisplay?: ?string,
     *   totalRefundInPayoutCurrency?: ?float,
     *   payment?: ?PostReturnsResponseReturnsItemPayment,
     *   reason?: ?string,
     *   note?: ?string,
     *   type?: ?string,
     *   refundPerformerType?: ?string,
     *   refundSourceComponent?: ?string,
     *   original?: ?PostReturnsResponseReturnsItemOriginal,
     *   customer?: ?PostReturnsResponseReturnsItemCustomer,
     *   items?: ?array<PostReturnsResponseReturnsItemItemsItem>,
     *   refundPerformer?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->return = $values['return'] ?? null;
        $this->quote = $values['quote'] ?? null;
        $this->reference = $values['reference'] ?? null;
        $this->completed = $values['completed'] ?? null;
        $this->changed = $values['changed'] ?? null;
        $this->changedValue = $values['changedValue'] ?? null;
        $this->changedInSeconds = $values['changedInSeconds'] ?? null;
        $this->changedDisplay = $values['changedDisplay'] ?? null;
        $this->changedDisplayIso8601 = $values['changedDisplayIso8601'] ?? null;
        $this->live = $values['live'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->payoutCurrency = $values['payoutCurrency'] ?? null;
        $this->totalReturn = $values['totalReturn'] ?? null;
        $this->totalReturnDisplay = $values['totalReturnDisplay'] ?? null;
        $this->totalReturnInPayoutCurrency = $values['totalReturnInPayoutCurrency'] ?? null;
        $this->totalReturnInPayoutCurrencyDisplay = $values['totalReturnInPayoutCurrencyDisplay'] ?? null;
        $this->tax = $values['tax'] ?? null;
        $this->taxDisplay = $values['taxDisplay'] ?? null;
        $this->taxInPayoutCurrency = $values['taxInPayoutCurrency'] ?? null;
        $this->taxInPayoutCurrencyDisplay = $values['taxInPayoutCurrencyDisplay'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->subtotalDisplay = $values['subtotalDisplay'] ?? null;
        $this->subtotalInPayoutCurrency = $values['subtotalInPayoutCurrency'] ?? null;
        $this->subtotalInPayoutCurrencyDisplay = $values['subtotalInPayoutCurrencyDisplay'] ?? null;
        $this->totalRefundInPayoutCurrency = $values['totalRefundInPayoutCurrency'] ?? null;
        $this->payment = $values['payment'] ?? null;
        $this->reason = $values['reason'] ?? null;
        $this->note = $values['note'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->refundPerformerType = $values['refundPerformerType'] ?? null;
        $this->refundSourceComponent = $values['refundSourceComponent'] ?? null;
        $this->original = $values['original'] ?? null;
        $this->customer = $values['customer'] ?? null;
        $this->items = $values['items'] ?? null;
        $this->refundPerformer = $values['refundPerformer'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
