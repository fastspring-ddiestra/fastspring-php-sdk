<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Customer contact details.
 */
class ProformaInvoiceResponseContact extends JsonSerializableType
{
    /**
     * @var ?string $email Email address of the customer.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $firstName First name of the customer.
     */
    #[JsonProperty('firstName')]
    public ?string $firstName;

    /**
     * @var ?string $phone Phone number of the customer.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?string $company Company name of the customer.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?ProformaInvoiceResponseContactAddress $address Customer address.
     */
    #[JsonProperty('address')]
    public ?ProformaInvoiceResponseContactAddress $address;

    /**
     * @param array{
     *   email?: ?string,
     *   firstName?: ?string,
     *   phone?: ?string,
     *   company?: ?string,
     *   address?: ?ProformaInvoiceResponseContactAddress,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->email = $values['email'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->phone = $values['phone'] ?? null;
        $this->company = $values['company'] ?? null;
        $this->address = $values['address'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
