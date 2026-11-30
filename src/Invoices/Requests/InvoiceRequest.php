<?php

namespace DFS\Invoices\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Invoices\Types\InvoiceRequestContactsItem;
use DFS\Core\Types\ArrayType;
use DateTime;
use DFS\Core\Types\Date;
use DFS\Invoices\Types\InvoiceRequestInvoiceItemsItem;
use DFS\Invoices\Types\InvoiceRequestMode;

class InvoiceRequest extends JsonSerializableType
{
    /**
     * @var string $currencyCode ISO 4217 currency code used for the invoice.
     */
    #[JsonProperty('currencyCode')]
    public string $currencyCode;

    /**
     * @var ?string $languageCode Language/locale code for the invoice.
     */
    #[JsonProperty('languageCode')]
    public ?string $languageCode;

    /**
     * @var ?bool $autoConvertPaymentCurrency Whether to auto-convert the currency based on the buyer’s location.
     */
    #[JsonProperty('autoConvertPaymentCurrency')]
    public ?bool $autoConvertPaymentCurrency;

    /**
     * @var array<InvoiceRequestContactsItem> $contacts Billing and delivery contact details for the invoice.
     */
    #[JsonProperty('contacts'), ArrayType([InvoiceRequestContactsItem::class])]
    public array $contacts;

    /**
     * @var ?DateTime $dueDate When the invoice is due (ISO 8601 format).
     */
    #[JsonProperty('dueDate'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $dueDate;

    /**
     * @var ?string $invoiceNote Optional non-structured note for internal or customer use.
     */
    #[JsonProperty('invoiceNote')]
    public ?string $invoiceNote;

    /**
     * @var array<InvoiceRequestInvoiceItemsItem> $invoiceItems Line items (products/services) included in the invoice.
     */
    #[JsonProperty('invoiceItems'), ArrayType([InvoiceRequestInvoiceItemsItem::class])]
    public array $invoiceItems;

    /**
     * @var string $paymentMethod Payment method to use. Common values include CARD, PAYPAL, WIRE, ACH. Refer to FastSpring dashboard for the full list of supported methods.
     */
    #[JsonProperty('paymentMethod')]
    public string $paymentMethod;

    /**
     * @var value-of<InvoiceRequestMode> $mode Mode used to create the invoice (test or live).
     */
    #[JsonProperty('mode')]
    public string $mode;

    /**
     * @var ?string $tagsJson Stringified JSON object of key-value pairs to attach as metadata to this invoice. Values may be strings or arrays of strings. Must be serialized as a JSON string (not a nested object). Stored on the invoice and returned in both POST and GET responses.
     */
    #[JsonProperty('tagsJson')]
    public ?string $tagsJson;

    /**
     * @param array{
     *   currencyCode: string,
     *   contacts: array<InvoiceRequestContactsItem>,
     *   invoiceItems: array<InvoiceRequestInvoiceItemsItem>,
     *   paymentMethod: string,
     *   mode: value-of<InvoiceRequestMode>,
     *   languageCode?: ?string,
     *   autoConvertPaymentCurrency?: ?bool,
     *   dueDate?: ?DateTime,
     *   invoiceNote?: ?string,
     *   tagsJson?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->currencyCode = $values['currencyCode'];
        $this->languageCode = $values['languageCode'] ?? null;
        $this->autoConvertPaymentCurrency = $values['autoConvertPaymentCurrency'] ?? null;
        $this->contacts = $values['contacts'];
        $this->dueDate = $values['dueDate'] ?? null;
        $this->invoiceNote = $values['invoiceNote'] ?? null;
        $this->invoiceItems = $values['invoiceItems'];
        $this->paymentMethod = $values['paymentMethod'];
        $this->mode = $values['mode'];
        $this->tagsJson = $values['tagsJson'] ?? null;
    }
}
