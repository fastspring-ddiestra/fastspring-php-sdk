<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Original order details associated with the return.
 */
class PostReturnsResponseReturnsItemOriginal extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the original order.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $order Order identifier.
     */
    #[JsonProperty('order')]
    public ?string $order;

    /**
     * @var ?string $reference Reference code for the original order.
     */
    #[JsonProperty('reference')]
    public ?string $reference;

    /**
     * @var ?string $account Account identifier associated with the original order.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?string $currency Currency of the original order amount.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $payoutCurrency Currency in which the payout was made for the original order.
     */
    #[JsonProperty('payoutCurrency')]
    public ?string $payoutCurrency;

    /**
     * @var ?float $total Total amount of the original order.
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?string $totalDisplay Formatted display of the total amount of the original order.
     */
    #[JsonProperty('totalDisplay')]
    public ?string $totalDisplay;

    /**
     * @var ?float $totalInPayoutCurrency Total amount in payout currency of the original order.
     */
    #[JsonProperty('totalInPayoutCurrency')]
    public ?float $totalInPayoutCurrency;

    /**
     * @var ?string $totalInPayoutCurrencyDisplay Formatted display of the total amount in payout currency of the original order.
     */
    #[JsonProperty('totalInPayoutCurrencyDisplay')]
    public ?string $totalInPayoutCurrencyDisplay;

    /**
     * @var ?float $tax Tax amount on the original order.
     */
    #[JsonProperty('tax')]
    public ?float $tax;

    /**
     * @var ?string $taxDisplay Formatted display of the tax amount on the original order.
     */
    #[JsonProperty('taxDisplay')]
    public ?string $taxDisplay;

    /**
     * @var ?float $taxInPayoutCurrency Tax amount in payout currency for the original order.
     */
    #[JsonProperty('taxInPayoutCurrency')]
    public ?float $taxInPayoutCurrency;

    /**
     * @var ?string $taxInPayoutCurrencyDisplay Formatted display of the tax amount in payout currency for the original order.
     */
    #[JsonProperty('taxInPayoutCurrencyDisplay')]
    public ?string $taxInPayoutCurrencyDisplay;

    /**
     * @var ?float $subtotal Subtotal amount of the original order.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Formatted display of the subtotal amount of the original order.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $subtotalInPayoutCurrency Subtotal amount in payout currency of the original order.
     */
    #[JsonProperty('subtotalInPayoutCurrency')]
    public ?float $subtotalInPayoutCurrency;

    /**
     * @var ?string $subtotalInPayoutCurrencyDisplay Formatted display of the subtotal amount in payout currency of the original order.
     */
    #[JsonProperty('subtotalInPayoutCurrencyDisplay')]
    public ?string $subtotalInPayoutCurrencyDisplay;

    /**
     * @var ?array<string> $notes List of notes associated with the original order.
     */
    #[JsonProperty('notes'), ArrayType(['string'])]
    public ?array $notes;

    /**
     * @var ?array<string, string> $tags Tags associated with the original order.
     */
    #[JsonProperty('tags'), ArrayType(['string' => 'string'])]
    public ?array $tags;

    /**
     * @param array{
     *   id?: ?string,
     *   order?: ?string,
     *   reference?: ?string,
     *   account?: ?string,
     *   currency?: ?string,
     *   payoutCurrency?: ?string,
     *   total?: ?float,
     *   totalDisplay?: ?string,
     *   totalInPayoutCurrency?: ?float,
     *   totalInPayoutCurrencyDisplay?: ?string,
     *   tax?: ?float,
     *   taxDisplay?: ?string,
     *   taxInPayoutCurrency?: ?float,
     *   taxInPayoutCurrencyDisplay?: ?string,
     *   subtotal?: ?float,
     *   subtotalDisplay?: ?string,
     *   subtotalInPayoutCurrency?: ?float,
     *   subtotalInPayoutCurrencyDisplay?: ?string,
     *   notes?: ?array<string>,
     *   tags?: ?array<string, string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->order = $values['order'] ?? null;
        $this->reference = $values['reference'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->payoutCurrency = $values['payoutCurrency'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->totalDisplay = $values['totalDisplay'] ?? null;
        $this->totalInPayoutCurrency = $values['totalInPayoutCurrency'] ?? null;
        $this->totalInPayoutCurrencyDisplay = $values['totalInPayoutCurrencyDisplay'] ?? null;
        $this->tax = $values['tax'] ?? null;
        $this->taxDisplay = $values['taxDisplay'] ?? null;
        $this->taxInPayoutCurrency = $values['taxInPayoutCurrency'] ?? null;
        $this->taxInPayoutCurrencyDisplay = $values['taxInPayoutCurrencyDisplay'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->subtotalDisplay = $values['subtotalDisplay'] ?? null;
        $this->subtotalInPayoutCurrency = $values['subtotalInPayoutCurrency'] ?? null;
        $this->subtotalInPayoutCurrencyDisplay = $values['subtotalInPayoutCurrencyDisplay'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->tags = $values['tags'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
