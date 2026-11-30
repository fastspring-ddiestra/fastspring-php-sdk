<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;

class RetrieveCharges extends JsonSerializableType
{
    /**
     * @var ?string $currency Three-letter currency code (<a href="https://en.wikipedia.org/wiki/ISO_4217">ISO 4217</a>).
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?float $total Total after discounts and taxes.
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?string $payoutCurrency Three-letter currency code (<a href="https://en.wikipedia.org/wiki/ISO_4217">ISO 4217</a>).
     */
    #[JsonProperty('payoutCurrency')]
    public ?string $payoutCurrency;

    /**
     * @var ?float $totalInPayoutCurrency Total after discounts and taxes.
     */
    #[JsonProperty('totalInPayoutCurrency')]
    public ?float $totalInPayoutCurrency;

    /**
     * @var ?value-of<RetrieveChargesStatus> $status The status of the charge.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $order The order ID associated with this charge.
     */
    #[JsonProperty('order')]
    public ?string $order;

    /**
     * @var ?string $orderReference The order reference associated with this charge.
     */
    #[JsonProperty('orderReference')]
    public ?string $orderReference;

    /**
     * @var ?string $subscription The subscription ID associated with this charge.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?int $timestamp The timestamp when this charge happened (Unix).
     */
    #[JsonProperty('timestamp')]
    public ?int $timestamp;

    /**
     * @var ?int $timestampValue The timestamp when this charge happened (Unix).
     */
    #[JsonProperty('timestampValue')]
    public ?int $timestampValue;

    /**
     * @var ?int $timestampInSeconds The timestamp when this charge happened (Unix seconds).
     */
    #[JsonProperty('timestampInSeconds')]
    public ?int $timestampInSeconds;

    /**
     * @var ?string $timestampDisplay The timestamp when this charge happened (MM/DD/YY).
     */
    #[JsonProperty('timestampDisplay')]
    public ?string $timestampDisplay;

    /**
     * @var ?DateTime $timestampDisplayIso8601 The timestamp when this charge happened (<a href="https://www.iso.org/iso-8601-date-and-time-format.html">ISO 8601</a>).
     */
    #[JsonProperty('timestampDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $timestampDisplayIso8601;

    /**
     * @param array{
     *   currency?: ?string,
     *   total?: ?float,
     *   payoutCurrency?: ?string,
     *   totalInPayoutCurrency?: ?float,
     *   status?: ?value-of<RetrieveChargesStatus>,
     *   order?: ?string,
     *   orderReference?: ?string,
     *   subscription?: ?string,
     *   timestamp?: ?int,
     *   timestampValue?: ?int,
     *   timestampInSeconds?: ?int,
     *   timestampDisplay?: ?string,
     *   timestampDisplayIso8601?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->currency = $values['currency'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->payoutCurrency = $values['payoutCurrency'] ?? null;
        $this->totalInPayoutCurrency = $values['totalInPayoutCurrency'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->order = $values['order'] ?? null;
        $this->orderReference = $values['orderReference'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
        $this->timestamp = $values['timestamp'] ?? null;
        $this->timestampValue = $values['timestampValue'] ?? null;
        $this->timestampInSeconds = $values['timestampInSeconds'] ?? null;
        $this->timestampDisplay = $values['timestampDisplay'] ?? null;
        $this->timestampDisplayIso8601 = $values['timestampDisplayIso8601'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
