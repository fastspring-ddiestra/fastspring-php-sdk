<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;
use DFS\Core\Types\ArrayType;

class ListAllQuotesResponseEmbeddedQuotesItem extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the quote.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?bool $buyerGenerated Indicates if the quote was created by the buyer.
     */
    #[JsonProperty('buyerGenerated')]
    public ?bool $buyerGenerated;

    /**
     * @var ?bool $copyNotesToInvoice Determines whether notes should be copied to the invoice.
     */
    #[JsonProperty('copyNotesToInvoice')]
    public ?bool $copyNotesToInvoice;

    /**
     * @var ?string $coupon Coupon code applied to the quote, if any.
     */
    #[JsonProperty('coupon')]
    public ?string $coupon;

    /**
     * @var ?DateTime $created Timestamp when the quote was created.
     */
    #[JsonProperty('created'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $created;

    /**
     * @var ?ListAllQuotesResponseEmbeddedQuotesItemCreatedBy $createdBy Information about the user who created this quote.
     */
    #[JsonProperty('createdBy')]
    public ?ListAllQuotesResponseEmbeddedQuotesItemCreatedBy $createdBy;

    /**
     * @var ?string $currency Currency code used in the quote.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?float $discount Discount amount in base currency.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?string $discountDisplay Formatted display of the discount in base currency.
     */
    #[JsonProperty('discountDisplay')]
    public ?string $discountDisplay;

    /**
     * @var ?float $discountInPayoutCurrency Discount amount in the payout currency.
     */
    #[JsonProperty('discountInPayoutCurrency')]
    public ?float $discountInPayoutCurrency;

    /**
     * @var ?string $discountInPayoutCurrencyDisplay Formatted display of the discount in the payout currency.
     */
    #[JsonProperty('discountInPayoutCurrencyDisplay')]
    public ?string $discountInPayoutCurrencyDisplay;

    /**
     * @var ?DateTime $expires Timestamp when the quote expires.
     */
    #[JsonProperty('expires'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $expires;

    /**
     * @var ?int $expirationDateDays Number of days until the quote expires.
     */
    #[JsonProperty('expirationDateDays')]
    public ?int $expirationDateDays;

    /**
     * @var ?value-of<ListAllQuotesResponseEmbeddedQuotesItemFulfillmentTerm> $fulfillmentTerm Defines when the quote is fulfilled (e.g., ON_PAYMENT).
     */
    #[JsonProperty('fulfillmentTerm')]
    public ?string $fulfillmentTerm;

    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItem> $items Array of items included in the quote.
     */
    #[JsonProperty('items'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItemItemsItem::class])]
    public ?array $items;

    /**
     * @var ?string $name Name or label for the quote.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $notes Additional notes for the quote.
     */
    #[JsonProperty('notes')]
    public ?string $notes;

    /**
     * @var ?int $netTermsDays Number of days for net payment terms.
     */
    #[JsonProperty('netTermsDays')]
    public ?int $netTermsDays;

    /**
     * @var ?string $quoteUrl URL to view or manage the quote.
     */
    #[JsonProperty('quoteUrl')]
    public ?string $quoteUrl;

    /**
     * @var ?ListAllQuotesResponseEmbeddedQuotesItemRecipient $recipient Recipient information for the quote.
     */
    #[JsonProperty('recipient')]
    public ?ListAllQuotesResponseEmbeddedQuotesItemRecipient $recipient;

    /**
     * @var ?ListAllQuotesResponseEmbeddedQuotesItemRecipientAddress $recipientAddress Address of the quote recipient.
     */
    #[JsonProperty('recipientAddress')]
    public ?ListAllQuotesResponseEmbeddedQuotesItemRecipientAddress $recipientAddress;

    /**
     * @var ?string $siteId Identifier of the site associated with this quote.
     */
    #[JsonProperty('siteId')]
    public ?string $siteId;

    /**
     * @var ?value-of<ListAllQuotesResponseEmbeddedQuotesItemStatus> $status Current status of the quote.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItemStatusHistoryItem> $statusHistory Array of objects describing status transitions.
     */
    #[JsonProperty('statusHistory'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItemStatusHistoryItem::class])]
    public ?array $statusHistory;

    /**
     * @var ?float $subtotal Subtotal in base currency before discounts and tax.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Formatted display of the subtotal.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $subtotalInPayoutCurrency Subtotal in the payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrency')]
    public ?float $subtotalInPayoutCurrency;

    /**
     * @var ?string $subtotalInPayoutCurrencyDisplay Formatted display of the subtotal in the payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrencyDisplay')]
    public ?string $subtotalInPayoutCurrencyDisplay;

    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItemTagsItem> $tags Array of tag objects associated with the quote.
     */
    #[JsonProperty('tags'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItemTagsItem::class])]
    public ?array $tags;

    /**
     * @var ?float $tax Total tax amount in base currency.
     */
    #[JsonProperty('tax')]
    public ?float $tax;

    /**
     * @var ?float $taxRate Tax rate applied, if any.
     */
    #[JsonProperty('taxRate')]
    public ?float $taxRate;

    /**
     * @var ?string $taxType Type of tax applied (e.g., TAX, VAT).
     */
    #[JsonProperty('taxType')]
    public ?string $taxType;

    /**
     * @var ?float $total Final total in base currency, after discounts/tax.
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?string $totalDisplay Formatted display of the total amount.
     */
    #[JsonProperty('totalDisplay')]
    public ?string $totalDisplay;

    /**
     * @var ?float $totalInPayoutCurrency Total in the payout currency.
     */
    #[JsonProperty('totalInPayoutCurrency')]
    public ?float $totalInPayoutCurrency;

    /**
     * @var ?string $totalInPayoutCurrencyDisplay Formatted display of the total in payout currency.
     */
    #[JsonProperty('totalInPayoutCurrencyDisplay')]
    public ?string $totalInPayoutCurrencyDisplay;

    /**
     * @var ?DateTime $updated Timestamp when the quote was last updated.
     */
    #[JsonProperty('updated'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updated;

    /**
     * @var ?string $taxId Tax ID associated with the quote, if any.
     */
    #[JsonProperty('taxId')]
    public ?string $taxId;

    /**
     * @var ?string $source Source from which the quote was generated (e.g., MANAGER).
     */
    #[JsonProperty('source')]
    public ?string $source;

    /**
     * @var ?string $sourceIp IP address from which the quote was created or updated.
     */
    #[JsonProperty('sourceIP')]
    public ?string $sourceIp;

    /**
     * @var ?string $orderReference Reference to an associated order, if any.
     */
    #[JsonProperty('orderReference')]
    public ?string $orderReference;

    /**
     * @var ?bool $isGrossTax Indicates whether the quote uses gross tax.
     */
    #[JsonProperty('isGrossTax')]
    public ?bool $isGrossTax;

    /**
     * @var ?string $invoiceId Invoice ID associated with this quote, if any.
     */
    #[JsonProperty('invoiceId')]
    public ?string $invoiceId;

    /**
     * @param array{
     *   id?: ?string,
     *   buyerGenerated?: ?bool,
     *   copyNotesToInvoice?: ?bool,
     *   coupon?: ?string,
     *   created?: ?DateTime,
     *   createdBy?: ?ListAllQuotesResponseEmbeddedQuotesItemCreatedBy,
     *   currency?: ?string,
     *   discount?: ?float,
     *   discountDisplay?: ?string,
     *   discountInPayoutCurrency?: ?float,
     *   discountInPayoutCurrencyDisplay?: ?string,
     *   expires?: ?DateTime,
     *   expirationDateDays?: ?int,
     *   fulfillmentTerm?: ?value-of<ListAllQuotesResponseEmbeddedQuotesItemFulfillmentTerm>,
     *   items?: ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItem>,
     *   name?: ?string,
     *   notes?: ?string,
     *   netTermsDays?: ?int,
     *   quoteUrl?: ?string,
     *   recipient?: ?ListAllQuotesResponseEmbeddedQuotesItemRecipient,
     *   recipientAddress?: ?ListAllQuotesResponseEmbeddedQuotesItemRecipientAddress,
     *   siteId?: ?string,
     *   status?: ?value-of<ListAllQuotesResponseEmbeddedQuotesItemStatus>,
     *   statusHistory?: ?array<ListAllQuotesResponseEmbeddedQuotesItemStatusHistoryItem>,
     *   subtotal?: ?float,
     *   subtotalDisplay?: ?string,
     *   subtotalInPayoutCurrency?: ?float,
     *   subtotalInPayoutCurrencyDisplay?: ?string,
     *   tags?: ?array<ListAllQuotesResponseEmbeddedQuotesItemTagsItem>,
     *   tax?: ?float,
     *   taxRate?: ?float,
     *   taxType?: ?string,
     *   total?: ?float,
     *   totalDisplay?: ?string,
     *   totalInPayoutCurrency?: ?float,
     *   totalInPayoutCurrencyDisplay?: ?string,
     *   updated?: ?DateTime,
     *   taxId?: ?string,
     *   source?: ?string,
     *   sourceIp?: ?string,
     *   orderReference?: ?string,
     *   isGrossTax?: ?bool,
     *   invoiceId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->buyerGenerated = $values['buyerGenerated'] ?? null;
        $this->copyNotesToInvoice = $values['copyNotesToInvoice'] ?? null;
        $this->coupon = $values['coupon'] ?? null;
        $this->created = $values['created'] ?? null;
        $this->createdBy = $values['createdBy'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->discountDisplay = $values['discountDisplay'] ?? null;
        $this->discountInPayoutCurrency = $values['discountInPayoutCurrency'] ?? null;
        $this->discountInPayoutCurrencyDisplay = $values['discountInPayoutCurrencyDisplay'] ?? null;
        $this->expires = $values['expires'] ?? null;
        $this->expirationDateDays = $values['expirationDateDays'] ?? null;
        $this->fulfillmentTerm = $values['fulfillmentTerm'] ?? null;
        $this->items = $values['items'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->netTermsDays = $values['netTermsDays'] ?? null;
        $this->quoteUrl = $values['quoteUrl'] ?? null;
        $this->recipient = $values['recipient'] ?? null;
        $this->recipientAddress = $values['recipientAddress'] ?? null;
        $this->siteId = $values['siteId'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->statusHistory = $values['statusHistory'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->subtotalDisplay = $values['subtotalDisplay'] ?? null;
        $this->subtotalInPayoutCurrency = $values['subtotalInPayoutCurrency'] ?? null;
        $this->subtotalInPayoutCurrencyDisplay = $values['subtotalInPayoutCurrencyDisplay'] ?? null;
        $this->tags = $values['tags'] ?? null;
        $this->tax = $values['tax'] ?? null;
        $this->taxRate = $values['taxRate'] ?? null;
        $this->taxType = $values['taxType'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->totalDisplay = $values['totalDisplay'] ?? null;
        $this->totalInPayoutCurrency = $values['totalInPayoutCurrency'] ?? null;
        $this->totalInPayoutCurrencyDisplay = $values['totalInPayoutCurrencyDisplay'] ?? null;
        $this->updated = $values['updated'] ?? null;
        $this->taxId = $values['taxId'] ?? null;
        $this->source = $values['source'] ?? null;
        $this->sourceIp = $values['sourceIp'] ?? null;
        $this->orderReference = $values['orderReference'] ?? null;
        $this->isGrossTax = $values['isGrossTax'] ?? null;
        $this->invoiceId = $values['invoiceId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
