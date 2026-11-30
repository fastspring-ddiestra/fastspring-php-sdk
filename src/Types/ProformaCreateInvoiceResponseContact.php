<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Customer contact details.
 */
class ProformaCreateInvoiceResponseContact extends JsonSerializableType
{
    /**
     * @var ?string $email Customer email.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $firstName Customer first name.
     */
    #[JsonProperty('firstName')]
    public ?string $firstName;

    /**
     * @var ?string $phone Customer phone number (optional).
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?string $company Customer company (optional).
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?ProformaCreateInvoiceResponseContactAddress $address Customer address.
     */
    #[JsonProperty('address')]
    public ?ProformaCreateInvoiceResponseContactAddress $address;

    /**
     * @param array{
     *   email?: ?string,
     *   firstName?: ?string,
     *   phone?: ?string,
     *   company?: ?string,
     *   address?: ?ProformaCreateInvoiceResponseContactAddress,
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
