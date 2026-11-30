<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ProformaInvoiceResponse extends JsonSerializableType
{
    /**
     * @var ?ProformaInvoiceResponseProformaInvoiceHeader $proformaInvoiceHeader Header details of the proforma invoice.
     */
    #[JsonProperty('proformaInvoiceHeader')]
    public ?ProformaInvoiceResponseProformaInvoiceHeader $proformaInvoiceHeader;

    /**
     * @var ?ProformaInvoiceResponseSupportContact $supportContact Support contact details.
     */
    #[JsonProperty('supportContact')]
    public ?ProformaInvoiceResponseSupportContact $supportContact;

    /**
     * @var ?ProformaInvoiceResponseMerchantContact $merchantContact Merchant contact details.
     */
    #[JsonProperty('merchantContact')]
    public ?ProformaInvoiceResponseMerchantContact $merchantContact;

    /**
     * @var ?ProformaInvoiceResponseContact $contact Customer contact details.
     */
    #[JsonProperty('contact')]
    public ?ProformaInvoiceResponseContact $contact;

    /**
     * @var ?ProformaInvoiceResponseItems $items Details of the items in the proforma invoice.
     */
    #[JsonProperty('items')]
    public ?ProformaInvoiceResponseItems $items;

    /**
     * @param array{
     *   proformaInvoiceHeader?: ?ProformaInvoiceResponseProformaInvoiceHeader,
     *   supportContact?: ?ProformaInvoiceResponseSupportContact,
     *   merchantContact?: ?ProformaInvoiceResponseMerchantContact,
     *   contact?: ?ProformaInvoiceResponseContact,
     *   items?: ?ProformaInvoiceResponseItems,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->proformaInvoiceHeader = $values['proformaInvoiceHeader'] ?? null;
        $this->supportContact = $values['supportContact'] ?? null;
        $this->merchantContact = $values['merchantContact'] ?? null;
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
