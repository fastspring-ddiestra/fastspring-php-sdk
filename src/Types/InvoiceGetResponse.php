<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DateTime;
use DFS\Core\Types\Date;

/**
 * Full response returned when retrieving an existing invoice by ID.
 */
class InvoiceGetResponse extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the invoice.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $acquisitionTransactionId Identifier of the acquisition transaction.
     */
    #[JsonProperty('acquisitionTransactionId')]
    public ?string $acquisitionTransactionId;

    /**
     * @var ?string $acquisitionReturnTransactionId ID of the return transaction, if applicable.
     */
    #[JsonProperty('acquisitionReturnTransactionId')]
    public ?string $acquisitionReturnTransactionId;

    /**
     * @var ?string $bankPaymentInstruction Bank instructions for manual payment (if any).
     */
    #[JsonProperty('bankPaymentInstruction')]
    public ?string $bankPaymentInstruction;

    /**
     * @var ?string $companyName Company that owns the invoice.
     */
    #[JsonProperty('companyName')]
    public ?string $companyName;

    /**
     * @var ?string $createdOn Timestamp of when the invoice was created. **Known API bug:** the API returns a malformed value with no seconds field and no time zone (for example `2026-11-17T15:37:882`, minutes followed by milliseconds), so it is typed as a plain string instead of `date-time`.
     */
    #[JsonProperty('createdOn')]
    public ?string $createdOn;

    /**
     * @var ?string $currency ISO 4217 currency code.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $customerReference Optional reference code from the customer.
     */
    #[JsonProperty('customerReference')]
    public ?string $customerReference;

    /**
     * @var ?string $dueDate Due date for the invoice. **Known API bug:** the API returns a malformed value with no seconds field and no time zone (for example `2026-12-17T00:00:000`, minutes followed by milliseconds), so it is typed as a plain string instead of `date-time`.
     */
    #[JsonProperty('dueDate')]
    public ?string $dueDate;

    /**
     * @var ?string $eguiNumber EGUI number for tax compliance (if applicable).
     */
    #[JsonProperty('eguiNumber')]
    public ?string $eguiNumber;

    /**
     * @var ?array<InvoiceItem> $items List of items in the invoice.
     */
    #[JsonProperty('items'), ArrayType([InvoiceItem::class])]
    public ?array $items;

    /**
     * @var ?value-of<InvoiceStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $language Language code used for the invoice.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?string $invoiceOrderType The type of order, if specified.
     */
    #[JsonProperty('invoiceOrderType')]
    public ?string $invoiceOrderType;

    /**
     * @var ?string $invoiceSecret Secure token for viewing the invoice.
     */
    #[JsonProperty('invoiceSecret')]
    public ?string $invoiceSecret;

    /**
     * @var ?value-of<InvoiceType> $invoiceType
     */
    #[JsonProperty('invoiceType')]
    public ?string $invoiceType;

    /**
     * @var ?int $netTermsDays Net terms in days, if defined.
     */
    #[JsonProperty('netTermsDays')]
    public ?int $netTermsDays;

    /**
     * @var ?string $orderApprovalType Indicates the invoice's approval mechanism.
     */
    #[JsonProperty('orderApprovalType')]
    public ?string $orderApprovalType;

    /**
     * @var ?bool $orderIsResumable Indicates if the order is resumable.
     */
    #[JsonProperty('orderIsResumable')]
    public ?bool $orderIsResumable;

    /**
     * @var ?string $orderReference Human-readable reference for the order.
     */
    #[JsonProperty('orderReference')]
    public ?string $orderReference;

    /**
     * @var ?DateTime $paymentDate Date payment was received according to rfc3339 https://www.rfc-editor.org/rfc/rfc3339#section-5.6.
     */
    #[JsonProperty('paymentDate'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $paymentDate;

    /**
     * @var ?Address $paymentReceiverAddress
     */
    #[JsonProperty('paymentReceiverAddress')]
    public ?Address $paymentReceiverAddress;

    /**
     * @var ?Contact $paymentReceiver
     */
    #[JsonProperty('paymentReceiver')]
    public ?Contact $paymentReceiver;

    /**
     * @var ?Contact $purchaser
     */
    #[JsonProperty('purchaser')]
    public ?Contact $purchaser;

    /**
     * @var ?Address $purchaserAddress
     */
    #[JsonProperty('purchaserAddress')]
    public ?Address $purchaserAddress;

    /**
     * @var ?Organization $purchaserOrganization
     */
    #[JsonProperty('purchaserOrganization')]
    public ?Organization $purchaserOrganization;

    /**
     * @var ?Contact $receiver
     */
    #[JsonProperty('receiver')]
    public ?Contact $receiver;

    /**
     * @var ?Address $receiverAddress
     */
    #[JsonProperty('receiverAddress')]
    public ?Address $receiverAddress;

    /**
     * @var ?Organization $receiverOrganization
     */
    #[JsonProperty('receiverOrganization')]
    public ?Organization $receiverOrganization;

    /**
     * @var ?array<string> $refunds List of any refunds applied to the invoice.
     */
    #[JsonProperty('refunds'), ArrayType(['string'])]
    public ?array $refunds;

    /**
     * @var ?DateTime $reminderDate Date a reminder was sent (if applicable).
     */
    #[JsonProperty('reminderDate'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $reminderDate;

    /**
     * @var ?float $shippingTotal Total shipping cost.
     */
    #[JsonProperty('shippingTotal')]
    public ?float $shippingTotal;

    /**
     * @var ?float $subTotal Subtotal before tax and discounts.
     */
    #[JsonProperty('subTotal')]
    public ?float $subTotal;

    /**
     * @var ?string $siteId FastSpring site identifier.
     */
    #[JsonProperty('siteId')]
    public ?string $siteId;

    /**
     * @var ?string $siteMainUrl Main URL for the site.
     */
    #[JsonProperty('siteMainUrl')]
    public ?string $siteMainUrl;

    /**
     * @var ?string $siteSupportEmail Support email address for the store.
     */
    #[JsonProperty('siteSupportEmail')]
    public ?string $siteSupportEmail;

    /**
     * @var ?string $taxExemptionId Tax exemption ID (if applicable).
     */
    #[JsonProperty('taxExemptionId')]
    public ?string $taxExemptionId;

    /**
     * @var ?float $taxRate Tax rate applied to the invoice.
     */
    #[JsonProperty('taxRate')]
    public ?float $taxRate;

    /**
     * @var ?string $taxType Type of tax applied to the invoice.
     */
    #[JsonProperty('taxType')]
    public ?string $taxType;

    /**
     * @var ?float $totalOrderValue Final amount due for the order.
     */
    #[JsonProperty('totalOrderValue')]
    public ?float $totalOrderValue;

    /**
     * @var ?float $totalDiscountValue Total discount amount.
     */
    #[JsonProperty('totalDiscountValue')]
    public ?float $totalDiscountValue;

    /**
     * @var ?float $totalListPriceValue Total price before any discounting.
     */
    #[JsonProperty('totalListPriceValue')]
    public ?float $totalListPriceValue;

    /**
     * @var ?float $totalTaxValue Total tax amount applied.
     */
    #[JsonProperty('totalTaxValue')]
    public ?float $totalTaxValue;

    /**
     * @var ?DateTime $updatedOn Timestamp for when the invoice was last updated.
     */
    #[JsonProperty('updatedOn'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedOn;

    /**
     * @var ?string $version Version of the invoice schema.
     */
    #[JsonProperty('version')]
    public ?string $version;

    /**
     * @var ?string $notes Freeform notes for the invoice.
     */
    #[JsonProperty('notes')]
    public ?string $notes;

    /**
     * @var ?string $tagsJson Stringified JSON metadata tags attached to the invoice. Returned in GET responses if set at creation.
     */
    #[JsonProperty('tagsJson')]
    public ?string $tagsJson;

    /**
     * @param array{
     *   id?: ?string,
     *   acquisitionTransactionId?: ?string,
     *   acquisitionReturnTransactionId?: ?string,
     *   bankPaymentInstruction?: ?string,
     *   companyName?: ?string,
     *   createdOn?: ?string,
     *   currency?: ?string,
     *   customerReference?: ?string,
     *   dueDate?: ?string,
     *   eguiNumber?: ?string,
     *   items?: ?array<InvoiceItem>,
     *   status?: ?value-of<InvoiceStatus>,
     *   language?: ?string,
     *   invoiceOrderType?: ?string,
     *   invoiceSecret?: ?string,
     *   invoiceType?: ?value-of<InvoiceType>,
     *   netTermsDays?: ?int,
     *   orderApprovalType?: ?string,
     *   orderIsResumable?: ?bool,
     *   orderReference?: ?string,
     *   paymentDate?: ?DateTime,
     *   paymentReceiverAddress?: ?Address,
     *   paymentReceiver?: ?Contact,
     *   purchaser?: ?Contact,
     *   purchaserAddress?: ?Address,
     *   purchaserOrganization?: ?Organization,
     *   receiver?: ?Contact,
     *   receiverAddress?: ?Address,
     *   receiverOrganization?: ?Organization,
     *   refunds?: ?array<string>,
     *   reminderDate?: ?DateTime,
     *   shippingTotal?: ?float,
     *   subTotal?: ?float,
     *   siteId?: ?string,
     *   siteMainUrl?: ?string,
     *   siteSupportEmail?: ?string,
     *   taxExemptionId?: ?string,
     *   taxRate?: ?float,
     *   taxType?: ?string,
     *   totalOrderValue?: ?float,
     *   totalDiscountValue?: ?float,
     *   totalListPriceValue?: ?float,
     *   totalTaxValue?: ?float,
     *   updatedOn?: ?DateTime,
     *   version?: ?string,
     *   notes?: ?string,
     *   tagsJson?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->acquisitionTransactionId = $values['acquisitionTransactionId'] ?? null;
        $this->acquisitionReturnTransactionId = $values['acquisitionReturnTransactionId'] ?? null;
        $this->bankPaymentInstruction = $values['bankPaymentInstruction'] ?? null;
        $this->companyName = $values['companyName'] ?? null;
        $this->createdOn = $values['createdOn'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->customerReference = $values['customerReference'] ?? null;
        $this->dueDate = $values['dueDate'] ?? null;
        $this->eguiNumber = $values['eguiNumber'] ?? null;
        $this->items = $values['items'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->invoiceOrderType = $values['invoiceOrderType'] ?? null;
        $this->invoiceSecret = $values['invoiceSecret'] ?? null;
        $this->invoiceType = $values['invoiceType'] ?? null;
        $this->netTermsDays = $values['netTermsDays'] ?? null;
        $this->orderApprovalType = $values['orderApprovalType'] ?? null;
        $this->orderIsResumable = $values['orderIsResumable'] ?? null;
        $this->orderReference = $values['orderReference'] ?? null;
        $this->paymentDate = $values['paymentDate'] ?? null;
        $this->paymentReceiverAddress = $values['paymentReceiverAddress'] ?? null;
        $this->paymentReceiver = $values['paymentReceiver'] ?? null;
        $this->purchaser = $values['purchaser'] ?? null;
        $this->purchaserAddress = $values['purchaserAddress'] ?? null;
        $this->purchaserOrganization = $values['purchaserOrganization'] ?? null;
        $this->receiver = $values['receiver'] ?? null;
        $this->receiverAddress = $values['receiverAddress'] ?? null;
        $this->receiverOrganization = $values['receiverOrganization'] ?? null;
        $this->refunds = $values['refunds'] ?? null;
        $this->reminderDate = $values['reminderDate'] ?? null;
        $this->shippingTotal = $values['shippingTotal'] ?? null;
        $this->subTotal = $values['subTotal'] ?? null;
        $this->siteId = $values['siteId'] ?? null;
        $this->siteMainUrl = $values['siteMainUrl'] ?? null;
        $this->siteSupportEmail = $values['siteSupportEmail'] ?? null;
        $this->taxExemptionId = $values['taxExemptionId'] ?? null;
        $this->taxRate = $values['taxRate'] ?? null;
        $this->taxType = $values['taxType'] ?? null;
        $this->totalOrderValue = $values['totalOrderValue'] ?? null;
        $this->totalDiscountValue = $values['totalDiscountValue'] ?? null;
        $this->totalListPriceValue = $values['totalListPriceValue'] ?? null;
        $this->totalTaxValue = $values['totalTaxValue'] ?? null;
        $this->updatedOn = $values['updatedOn'] ?? null;
        $this->version = $values['version'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->tagsJson = $values['tagsJson'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
