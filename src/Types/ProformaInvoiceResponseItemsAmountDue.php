<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details of the amount due.
 */
class ProformaInvoiceResponseItemsAmountDue extends JsonSerializableType
{
    /**
     * @var ?float $prorationSubtotal Proration subtotal amount.
     */
    #[JsonProperty('prorationSubtotal')]
    public ?float $prorationSubtotal;

    /**
     * @var ?string $prorationSubtotalDisplay Proration subtotal display amount.
     */
    #[JsonProperty('prorationSubtotalDisplay')]
    public ?string $prorationSubtotalDisplay;

    /**
     * @var ?float $prorationTax Proration tax amount.
     */
    #[JsonProperty('prorationTax')]
    public ?float $prorationTax;

    /**
     * @var ?string $prorationTaxDisplay Proration tax display amount.
     */
    #[JsonProperty('prorationTaxDisplay')]
    public ?string $prorationTaxDisplay;

    /**
     * @var ?float $totalAmountDue Total amount due.
     */
    #[JsonProperty('totalAmountDue')]
    public ?float $totalAmountDue;

    /**
     * @var ?string $totalAmountDueDisplay Total amount due display.
     */
    #[JsonProperty('totalAmountDueDisplay')]
    public ?string $totalAmountDueDisplay;

    /**
     * @var ?int $nextChargeDate Next charge date in epoch milliseconds.
     */
    #[JsonProperty('nextChargeDate')]
    public ?int $nextChargeDate;

    /**
     * @var ?string $nextChargeDateDisplay Next charge date in human-readable format.
     */
    #[JsonProperty('nextChargeDateDisplay')]
    public ?string $nextChargeDateDisplay;

    /**
     * @var ?string $nextChargeDateDisplayIso8601 Next charge date in ISO 8601 format.
     */
    #[JsonProperty('nextChargeDateDisplayISO8601')]
    public ?string $nextChargeDateDisplayIso8601;

    /**
     * @var ?float $nextChargeAmount Next charge amount.
     */
    #[JsonProperty('nextChargeAmount')]
    public ?float $nextChargeAmount;

    /**
     * @var ?string $nextChargeAmountDisplay Next charge amount display.
     */
    #[JsonProperty('nextChargeAmountDisplay')]
    public ?string $nextChargeAmountDisplay;

    /**
     * @param array{
     *   prorationSubtotal?: ?float,
     *   prorationSubtotalDisplay?: ?string,
     *   prorationTax?: ?float,
     *   prorationTaxDisplay?: ?string,
     *   totalAmountDue?: ?float,
     *   totalAmountDueDisplay?: ?string,
     *   nextChargeDate?: ?int,
     *   nextChargeDateDisplay?: ?string,
     *   nextChargeDateDisplayIso8601?: ?string,
     *   nextChargeAmount?: ?float,
     *   nextChargeAmountDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->prorationSubtotal = $values['prorationSubtotal'] ?? null;
        $this->prorationSubtotalDisplay = $values['prorationSubtotalDisplay'] ?? null;
        $this->prorationTax = $values['prorationTax'] ?? null;
        $this->prorationTaxDisplay = $values['prorationTaxDisplay'] ?? null;
        $this->totalAmountDue = $values['totalAmountDue'] ?? null;
        $this->totalAmountDueDisplay = $values['totalAmountDueDisplay'] ?? null;
        $this->nextChargeDate = $values['nextChargeDate'] ?? null;
        $this->nextChargeDateDisplay = $values['nextChargeDateDisplay'] ?? null;
        $this->nextChargeDateDisplayIso8601 = $values['nextChargeDateDisplayIso8601'] ?? null;
        $this->nextChargeAmount = $values['nextChargeAmount'] ?? null;
        $this->nextChargeAmountDisplay = $values['nextChargeAmountDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
