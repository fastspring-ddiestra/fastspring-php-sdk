<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DateTime;
use DFS\Core\Types\Date;

/**
 * Details of a single item in the invoice.
 */
class InvoiceItem extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the invoice item.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $acquisitionTransactionItemId ID of the original transaction item.
     */
    #[JsonProperty('acquisitionTransactionItemId')]
    public ?string $acquisitionTransactionItemId;

    /**
     * @var ?string $display Display name of the item.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?string $invoiceId ID of the parent invoice.
     */
    #[JsonProperty('invoiceId')]
    public ?string $invoiceId;

    /**
     * @var ?string $parentId ID of the parent item, if this is a child item.
     */
    #[JsonProperty('parentId')]
    public ?string $parentId;

    /**
     * @var ?array<string> $childItems Array of any child items (usually empty).
     */
    #[JsonProperty('childItems'), ArrayType(['string'])]
    public ?array $childItems;

    /**
     * @var ?string $productFormat Format of the product (e.g., DIGITAL, PHYSICAL).
     */
    #[JsonProperty('productFormat')]
    public ?string $productFormat;

    /**
     * @var ?string $productPath Catalog identifier or path for the product.
     */
    #[JsonProperty('productPath')]
    public ?string $productPath;

    /**
     * @var ?string $productType Type of product (BASE, ADD-ON, etc).
     */
    #[JsonProperty('productType')]
    public ?string $productType;

    /**
     * @var ?float $listPrice Unit price of the item before tax.
     */
    #[JsonProperty('listPrice')]
    public ?float $listPrice;

    /**
     * @var ?string $freeTrialPeriod Free trial duration, if applicable.
     */
    #[JsonProperty('freeTrialPeriod')]
    public ?string $freeTrialPeriod;

    /**
     * @var ?string $period Subscription billing period (e.g., monthly).
     */
    #[JsonProperty('period')]
    public ?string $period;

    /**
     * @var ?int $periodCount Number of billing periods.
     */
    #[JsonProperty('periodCount')]
    public ?int $periodCount;

    /**
     * @var ?DateTime $periodEndDate Date when the billing period ends.
     */
    #[JsonProperty('periodEndDate'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $periodEndDate;

    /**
     * @var ?float $periodPrice Price charged for this billing period.
     */
    #[JsonProperty('periodPrice')]
    public ?float $periodPrice;

    /**
     * @var ?float $shippingPrice Cost of shipping applied to this item.
     */
    #[JsonProperty('shippingPrice')]
    public ?float $shippingPrice;

    /**
     * @var ?float $totalPreShippingPrice Item total before shipping and tax.
     */
    #[JsonProperty('totalPreShippingPrice')]
    public ?float $totalPreShippingPrice;

    /**
     * @var ?array<InvoiceItemItemTaxesItem> $itemTaxes Taxes applied to this item.
     */
    #[JsonProperty('itemTaxes'), ArrayType([InvoiceItemItemTaxesItem::class])]
    public ?array $itemTaxes;

    /**
     * @var ?bool $subscription Whether this is a subscription item.
     */
    #[JsonProperty('subscription')]
    public ?bool $subscription;

    /**
     * @var ?bool $autoRenew If this item auto-renews.
     */
    #[JsonProperty('autoRenew')]
    public ?bool $autoRenew;

    /**
     * @var ?bool $taxExempt Whether this item is exempt from tax.
     */
    #[JsonProperty('taxExempt')]
    public ?bool $taxExempt;

    /**
     * @var ?int $quantity Quantity of the product purchased.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?int $siblingPosition Position of this item relative to others.
     */
    #[JsonProperty('siblingPosition')]
    public ?int $siblingPosition;

    /**
     * @var ?string $extendedItemDescription Detailed description of the item.
     */
    #[JsonProperty('extendedItemDescription')]
    public ?string $extendedItemDescription;

    /**
     * @param array{
     *   id?: ?string,
     *   acquisitionTransactionItemId?: ?string,
     *   display?: ?string,
     *   invoiceId?: ?string,
     *   parentId?: ?string,
     *   childItems?: ?array<string>,
     *   productFormat?: ?string,
     *   productPath?: ?string,
     *   productType?: ?string,
     *   listPrice?: ?float,
     *   freeTrialPeriod?: ?string,
     *   period?: ?string,
     *   periodCount?: ?int,
     *   periodEndDate?: ?DateTime,
     *   periodPrice?: ?float,
     *   shippingPrice?: ?float,
     *   totalPreShippingPrice?: ?float,
     *   itemTaxes?: ?array<InvoiceItemItemTaxesItem>,
     *   subscription?: ?bool,
     *   autoRenew?: ?bool,
     *   taxExempt?: ?bool,
     *   quantity?: ?int,
     *   siblingPosition?: ?int,
     *   extendedItemDescription?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->acquisitionTransactionItemId = $values['acquisitionTransactionItemId'] ?? null;
        $this->display = $values['display'] ?? null;
        $this->invoiceId = $values['invoiceId'] ?? null;
        $this->parentId = $values['parentId'] ?? null;
        $this->childItems = $values['childItems'] ?? null;
        $this->productFormat = $values['productFormat'] ?? null;
        $this->productPath = $values['productPath'] ?? null;
        $this->productType = $values['productType'] ?? null;
        $this->listPrice = $values['listPrice'] ?? null;
        $this->freeTrialPeriod = $values['freeTrialPeriod'] ?? null;
        $this->period = $values['period'] ?? null;
        $this->periodCount = $values['periodCount'] ?? null;
        $this->periodEndDate = $values['periodEndDate'] ?? null;
        $this->periodPrice = $values['periodPrice'] ?? null;
        $this->shippingPrice = $values['shippingPrice'] ?? null;
        $this->totalPreShippingPrice = $values['totalPreShippingPrice'] ?? null;
        $this->itemTaxes = $values['itemTaxes'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
        $this->autoRenew = $values['autoRenew'] ?? null;
        $this->taxExempt = $values['taxExempt'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->siblingPosition = $values['siblingPosition'] ?? null;
        $this->extendedItemDescription = $values['extendedItemDescription'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
