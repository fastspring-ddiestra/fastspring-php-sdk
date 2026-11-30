<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class ProformaInvoiceResponseItemsProposedPlanAddonsItem extends JsonSerializableType
{
    /**
     * @var ?string $display Display name of the add-on.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $product Product code of the add-on.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?float $price Price of the add-on.
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @var ?string $priceDisplay Price display of the add-on.
     */
    #[JsonProperty('priceDisplay')]
    public ?string $priceDisplay;

    /**
     * @var ?float $discount Discount on the add-on.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?string $discountDisplay Discount display of the add-on.
     */
    #[JsonProperty('discountDisplay')]
    public ?string $discountDisplay;

    /**
     * @var ?array<DiscountAddOn> $discounts List of discounts applied to the add-on.
     */
    #[JsonProperty('discounts'), ArrayType([DiscountAddOn::class])]
    public ?array $discounts;

    /**
     * @var ?int $quantity Quantity of the add-on.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?float $subtotal Subtotal amount of the add-on.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Subtotal display amount of the add-on.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $tax Tax amount of the add-on.
     */
    #[JsonProperty('tax')]
    public ?float $tax;

    /**
     * @var ?string $taxDisplay Tax display amount of the add-on.
     */
    #[JsonProperty('taxDisplay')]
    public ?string $taxDisplay;

    /**
     * @var ?float $total Total amount of the add-on.
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?string $totalDisplay Total display amount of the add-on.
     */
    #[JsonProperty('totalDisplay')]
    public ?string $totalDisplay;

    /**
     * @var ?float $taxPercent Tax percentage of the add-on.
     */
    #[JsonProperty('taxPercent')]
    public ?float $taxPercent;

    /**
     * @var ?string $taxPercentDisplay Tax percentage display of the add-on.
     */
    #[JsonProperty('taxPercentDisplay')]
    public ?string $taxPercentDisplay;

    /**
     * @var ?float $proratedItemCharge Prorated item charge amount.
     */
    #[JsonProperty('proratedItemCharge')]
    public ?float $proratedItemCharge;

    /**
     * @var ?string $proratedItemChargeDisplay Prorated item charge display amount.
     */
    #[JsonProperty('proratedItemChargeDisplay')]
    public ?string $proratedItemChargeDisplay;

    /**
     * @var ?float $proratedItemCredit Prorated item credit amount.
     */
    #[JsonProperty('proratedItemCredit')]
    public ?float $proratedItemCredit;

    /**
     * @var ?string $proratedItemCreditDisplay Prorated item credit display amount.
     */
    #[JsonProperty('proratedItemCreditDisplay')]
    public ?string $proratedItemCreditDisplay;

    /**
     * @var ?float $proratedItemSubtotal Prorated item subtotal amount.
     */
    #[JsonProperty('proratedItemSubtotal')]
    public ?float $proratedItemSubtotal;

    /**
     * @var ?string $proratedItemSubtotalDisplay Prorated item subtotal display amount.
     */
    #[JsonProperty('proratedItemSubtotalDisplay')]
    public ?string $proratedItemSubtotalDisplay;

    /**
     * @var ?float $proratedItemTax Prorated item tax amount.
     */
    #[JsonProperty('proratedItemTax')]
    public ?float $proratedItemTax;

    /**
     * @var ?string $proratedItemTaxDisplay Prorated item tax display amount.
     */
    #[JsonProperty('proratedItemTaxDisplay')]
    public ?string $proratedItemTaxDisplay;

    /**
     * @var ?float $proratedItemTotal Prorated item total amount.
     */
    #[JsonProperty('proratedItemTotal')]
    public ?float $proratedItemTotal;

    /**
     * @var ?string $proratedItemTotalDisplay Prorated item total display amount.
     */
    #[JsonProperty('proratedItemTotalDisplay')]
    public ?string $proratedItemTotalDisplay;

    /**
     * @param array{
     *   display?: ?string,
     *   product?: ?string,
     *   price?: ?float,
     *   priceDisplay?: ?string,
     *   discount?: ?float,
     *   discountDisplay?: ?string,
     *   discounts?: ?array<DiscountAddOn>,
     *   quantity?: ?int,
     *   subtotal?: ?float,
     *   subtotalDisplay?: ?string,
     *   tax?: ?float,
     *   taxDisplay?: ?string,
     *   total?: ?float,
     *   totalDisplay?: ?string,
     *   taxPercent?: ?float,
     *   taxPercentDisplay?: ?string,
     *   proratedItemCharge?: ?float,
     *   proratedItemChargeDisplay?: ?string,
     *   proratedItemCredit?: ?float,
     *   proratedItemCreditDisplay?: ?string,
     *   proratedItemSubtotal?: ?float,
     *   proratedItemSubtotalDisplay?: ?string,
     *   proratedItemTax?: ?float,
     *   proratedItemTaxDisplay?: ?string,
     *   proratedItemTotal?: ?float,
     *   proratedItemTotalDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->display = $values['display'] ?? null;
        $this->product = $values['product'] ?? null;
        $this->price = $values['price'] ?? null;
        $this->priceDisplay = $values['priceDisplay'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->discountDisplay = $values['discountDisplay'] ?? null;
        $this->discounts = $values['discounts'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->subtotalDisplay = $values['subtotalDisplay'] ?? null;
        $this->tax = $values['tax'] ?? null;
        $this->taxDisplay = $values['taxDisplay'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->totalDisplay = $values['totalDisplay'] ?? null;
        $this->taxPercent = $values['taxPercent'] ?? null;
        $this->taxPercentDisplay = $values['taxPercentDisplay'] ?? null;
        $this->proratedItemCharge = $values['proratedItemCharge'] ?? null;
        $this->proratedItemChargeDisplay = $values['proratedItemChargeDisplay'] ?? null;
        $this->proratedItemCredit = $values['proratedItemCredit'] ?? null;
        $this->proratedItemCreditDisplay = $values['proratedItemCreditDisplay'] ?? null;
        $this->proratedItemSubtotal = $values['proratedItemSubtotal'] ?? null;
        $this->proratedItemSubtotalDisplay = $values['proratedItemSubtotalDisplay'] ?? null;
        $this->proratedItemTax = $values['proratedItemTax'] ?? null;
        $this->proratedItemTaxDisplay = $values['proratedItemTaxDisplay'] ?? null;
        $this->proratedItemTotal = $values['proratedItemTotal'] ?? null;
        $this->proratedItemTotalDisplay = $values['proratedItemTotalDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
