<?php

namespace DFS\Invoices\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class InvoiceRequestContactsItem extends JsonSerializableType
{
    /**
     * @var value-of<InvoiceRequestContactsItemContactType> $contactType Role of the contact in the invoice.
     */
    #[JsonProperty('contactType')]
    public string $contactType;

    /**
     * @var InvoiceRequestContact $contact
     */
    #[JsonProperty('contact')]
    public InvoiceRequestContact $contact;

    /**
     * @var ?InvoiceRequestContactsItemAddress $address
     */
    #[JsonProperty('address')]
    public ?InvoiceRequestContactsItemAddress $address;

    /**
     * @var ?InvoiceRequestContactsItemOrganization $organization Organization associated with the contact.
     */
    #[JsonProperty('organization')]
    public ?InvoiceRequestContactsItemOrganization $organization;

    /**
     * @param array{
     *   contactType: value-of<InvoiceRequestContactsItemContactType>,
     *   contact: InvoiceRequestContact,
     *   address?: ?InvoiceRequestContactsItemAddress,
     *   organization?: ?InvoiceRequestContactsItemOrganization,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->contactType = $values['contactType'];
        $this->contact = $values['contact'];
        $this->address = $values['address'] ?? null;
        $this->organization = $values['organization'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
