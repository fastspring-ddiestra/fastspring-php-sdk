<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ProformaCreateInvoiceResponse extends JsonSerializableType
{
    /**
     * @var ?ProformaCreateInvoiceResponseInvoice $invoice Details of the generated proforma invoice.
     */
    #[JsonProperty('invoice')]
    public ?ProformaCreateInvoiceResponseInvoice $invoice;

    /**
     * @var ?ProformaCreateInvoiceResponseProformaInvoiceHeader $proformaInvoiceHeader Header details of the proforma invoice.
     */
    #[JsonProperty('proformaInvoiceHeader')]
    public ?ProformaCreateInvoiceResponseProformaInvoiceHeader $proformaInvoiceHeader;

    /**
     * @var ?ProformaCreateInvoiceResponseSupportContact $supportContact Support contact details.
     */
    #[JsonProperty('supportContact')]
    public ?ProformaCreateInvoiceResponseSupportContact $supportContact;

    /**
     * @var ?ProformaCreateInvoiceResponseMerchantContact $merchantContact Merchant contact details.
     */
    #[JsonProperty('merchantContact')]
    public ?ProformaCreateInvoiceResponseMerchantContact $merchantContact;

    /**
     * @var ?ProformaCreateInvoiceResponseCoTerm $coTerm Co-term data if applicable.
     */
    #[JsonProperty('coTerm')]
    public ?ProformaCreateInvoiceResponseCoTerm $coTerm;

    /**
     * @var ?ProformaCreateInvoiceResponseContact $contact Customer contact details.
     */
    #[JsonProperty('contact')]
    public ?ProformaCreateInvoiceResponseContact $contact;

    /**
     * @var ?ProformaCreateInvoiceResponseItems $items Details of the items in the proforma invoice.
     */
    #[JsonProperty('items')]
    public ?ProformaCreateInvoiceResponseItems $items;

    /**
     * @param array{
     *   invoice?: ?ProformaCreateInvoiceResponseInvoice,
     *   proformaInvoiceHeader?: ?ProformaCreateInvoiceResponseProformaInvoiceHeader,
     *   supportContact?: ?ProformaCreateInvoiceResponseSupportContact,
     *   merchantContact?: ?ProformaCreateInvoiceResponseMerchantContact,
     *   coTerm?: ?ProformaCreateInvoiceResponseCoTerm,
     *   contact?: ?ProformaCreateInvoiceResponseContact,
     *   items?: ?ProformaCreateInvoiceResponseItems,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->invoice = $values['invoice'] ?? null;
        $this->proformaInvoiceHeader = $values['proformaInvoiceHeader'] ?? null;
        $this->supportContact = $values['supportContact'] ?? null;
        $this->merchantContact = $values['merchantContact'] ?? null;
        $this->coTerm = $values['coTerm'] ?? null;
        $this->contact = $values['contact'] ?? null;
        $this->items = $values['items'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
