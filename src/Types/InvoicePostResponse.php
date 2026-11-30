<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;
use DFS\Core\Types\ArrayType;

/**
 * Full response returned when retrieving or creating an invoice.
 */
class InvoicePostResponse extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the invoice.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $acquisitionTransactionId ID of the transaction that created the invoice.
     */
    #[JsonProperty('acquisitionTransactionId')]
    public ?string $acquisitionTransactionId;

    /**
     * @var ?string $companyName Name of the company or user issuing the invoice.
     */
    #[JsonProperty('companyName')]
    public ?string $companyName;

    /**
     * @var ?string $createdOn Date and time when the invoice was created. **Known API bug:** the create response returns a malformed value with no seconds field and no time zone (for example `2026-11-25T10:55:981`, minutes followed by milliseconds), so it is typed as a plain string instead of `date-time`.
     */
    #[JsonProperty('createdOn')]
    public ?string $createdOn;

    /**
     * @var ?string $currency ISO 4217 currency code.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?DateTime $dueDate Invoice due date.
     */
    #[JsonProperty('dueDate'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $dueDate;

    /**
     * @var ?array<InvoiceItem> $items List of invoice line items.
     */
    #[JsonProperty('items'), ArrayType([InvoiceItem::class])]
    public ?array $items;

    /**
     * @var ?value-of<InvoiceStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $language Language used for invoice content.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?string $invoiceSecret Secure token to view the invoice.
     */
    #[JsonProperty('invoiceSecret')]
    public ?string $invoiceSecret;

    /**
     * @var ?value-of<InvoiceType> $invoiceType
     */
    #[JsonProperty('invoiceType')]
    public ?string $invoiceType;

    /**
     * @var ?string $orderReference External reference for the order.
     */
    #[JsonProperty('orderReference')]
    public ?string $orderReference;

    /**
     * @var ?Contact $paymentReceiver
     */
    #[JsonProperty('paymentReceiver')]
    public ?Contact $paymentReceiver;

    /**
     * @var ?Address $paymentReceiverAddress
     */
    #[JsonProperty('paymentReceiverAddress')]
    public ?Address $paymentReceiverAddress;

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
     * @var ?float $shippingTotal Total shipping cost.
     */
    #[JsonProperty('shippingTotal')]
    public ?float $shippingTotal;

    /**
     * @var ?float $subTotal Subtotal amount before tax and discounts.
     */
    #[JsonProperty('subTotal')]
    public ?float $subTotal;

    /**
     * @var ?string $siteId FastSpring site ID.
     */
    #[JsonProperty('siteId')]
    public ?string $siteId;

    /**
     * @var ?float $taxRate Tax rate applied to the invoice.
     */
    #[JsonProperty('taxRate')]
    public ?float $taxRate;

    /**
     * @var ?string $taxType Type of tax applied.
     */
    #[JsonProperty('taxType')]
    public ?string $taxType;

    /**
     * @var ?float $totalOrderValue Final order value after taxes and discounts.
     */
    #[JsonProperty('totalOrderValue')]
    public ?float $totalOrderValue;

    /**
     * @var ?float $totalDiscountValue Total discounts applied to the invoice.
     */
    #[JsonProperty('totalDiscountValue')]
    public ?float $totalDiscountValue;

    /**
     * @var ?float $totalTaxValue Total tax applied to the invoice.
     */
    #[JsonProperty('totalTaxValue')]
    public ?float $totalTaxValue;

    /**
     * @var ?string $version Invoice version number.
     */
    #[JsonProperty('version')]
    public ?string $version;

    /**
     * @var ?string $notes Invoice notes for internal or customer reference.
     */
    #[JsonProperty('notes')]
    public ?string $notes;

    /**
     * @var ?string $paymentInvoiceWebLink Web URL to view the invoice.
     */
    #[JsonProperty('paymentInvoiceWebLink')]
    public ?string $paymentInvoiceWebLink;

    /**
     * @var ?string $paymentInvoicePdfLink Direct download URL for invoice PDF.
     */
    #[JsonProperty('paymentInvoicePdfLink')]
    public ?string $paymentInvoicePdfLink;

    /**
     * @var ?string $paymentInvoiceWebPayLink Payable session link for this invoice. The session remains valid until the expiration date, calculated as the payment due date plus the configured grace period. After expiration, the link is no longer payable, and a new session must be generated.
     */
    #[JsonProperty('paymentInvoiceWebPayLink')]
    public ?string $paymentInvoiceWebPayLink;

    /**
     * @var ?string $paymentCurrencyCode Currency used for invoice payment.
     */
    #[JsonProperty('paymentCurrencyCode')]
    public ?string $paymentCurrencyCode;

    /**
     * @var ?string $paymentOrderReference Order reference used in payment flow.
     */
    #[JsonProperty('paymentOrderReference')]
    public ?string $paymentOrderReference;

    /**
     * @var ?string $paymentDueDate Business due date for the invoice. The invoice remains payable via the session until session expiration, which equals the payment due date plus the grace period. **Known API bug:** the API returns a malformed value with no seconds field and no time zone (for example `2026-11-17T00:00:000`, minutes followed by milliseconds), so it is typed as a plain string instead of `date-time`.
     */
    #[JsonProperty('paymentDueDate')]
    public ?string $paymentDueDate;

    /**
     * @var ?InvoiceTotals $paymentTotals
     */
    #[JsonProperty('paymentTotals')]
    public ?InvoiceTotals $paymentTotals;

    /**
     * @var ?string $tagsJson Stringified JSON metadata tags attached to the invoice at creation. Returned verbatim in the POST response.
     */
    #[JsonProperty('tagsJson')]
    public ?string $tagsJson;

    /**
     * @param array{
     *   id?: ?string,
     *   acquisitionTransactionId?: ?string,
     *   companyName?: ?string,
     *   createdOn?: ?string,
     *   currency?: ?string,
     *   dueDate?: ?DateTime,
     *   items?: ?array<InvoiceItem>,
     *   status?: ?value-of<InvoiceStatus>,
     *   language?: ?string,
     *   invoiceSecret?: ?string,
     *   invoiceType?: ?value-of<InvoiceType>,
     *   orderReference?: ?string,
     *   paymentReceiver?: ?Contact,
     *   paymentReceiverAddress?: ?Address,
     *   purchaser?: ?Contact,
     *   purchaserAddress?: ?Address,
     *   purchaserOrganization?: ?Organization,
     *   receiver?: ?Contact,
     *   receiverAddress?: ?Address,
     *   receiverOrganization?: ?Organization,
     *   shippingTotal?: ?float,
     *   subTotal?: ?float,
     *   siteId?: ?string,
     *   taxRate?: ?float,
     *   taxType?: ?string,
     *   totalOrderValue?: ?float,
     *   totalDiscountValue?: ?float,
     *   totalTaxValue?: ?float,
     *   version?: ?string,
     *   notes?: ?string,
     *   paymentInvoiceWebLink?: ?string,
     *   paymentInvoicePdfLink?: ?string,
     *   paymentInvoiceWebPayLink?: ?string,
     *   paymentCurrencyCode?: ?string,
     *   paymentOrderReference?: ?string,
     *   paymentDueDate?: ?string,
     *   paymentTotals?: ?InvoiceTotals,
     *   tagsJson?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->acquisitionTransactionId = $values['acquisitionTransactionId'] ?? null;
        $this->companyName = $values['companyName'] ?? null;
        $this->createdOn = $values['createdOn'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->dueDate = $values['dueDate'] ?? null;
        $this->items = $values['items'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->invoiceSecret = $values['invoiceSecret'] ?? null;
        $this->invoiceType = $values['invoiceType'] ?? null;
        $this->orderReference = $values['orderReference'] ?? null;
        $this->paymentReceiver = $values['paymentReceiver'] ?? null;
        $this->paymentReceiverAddress = $values['paymentReceiverAddress'] ?? null;
        $this->purchaser = $values['purchaser'] ?? null;
        $this->purchaserAddress = $values['purchaserAddress'] ?? null;
        $this->purchaserOrganization = $values['purchaserOrganization'] ?? null;
        $this->receiver = $values['receiver'] ?? null;
        $this->receiverAddress = $values['receiverAddress'] ?? null;
        $this->receiverOrganization = $values['receiverOrganization'] ?? null;
        $this->shippingTotal = $values['shippingTotal'] ?? null;
        $this->subTotal = $values['subTotal'] ?? null;
        $this->siteId = $values['siteId'] ?? null;
        $this->taxRate = $values['taxRate'] ?? null;
        $this->taxType = $values['taxType'] ?? null;
        $this->totalOrderValue = $values['totalOrderValue'] ?? null;
        $this->totalDiscountValue = $values['totalDiscountValue'] ?? null;
        $this->totalTaxValue = $values['totalTaxValue'] ?? null;
        $this->version = $values['version'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->paymentInvoiceWebLink = $values['paymentInvoiceWebLink'] ?? null;
        $this->paymentInvoicePdfLink = $values['paymentInvoicePdfLink'] ?? null;
        $this->paymentInvoiceWebPayLink = $values['paymentInvoiceWebPayLink'] ?? null;
        $this->paymentCurrencyCode = $values['paymentCurrencyCode'] ?? null;
        $this->paymentOrderReference = $values['paymentOrderReference'] ?? null;
        $this->paymentDueDate = $values['paymentDueDate'] ?? null;
        $this->paymentTotals = $values['paymentTotals'] ?? null;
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
