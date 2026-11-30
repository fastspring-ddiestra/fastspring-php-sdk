<?php

namespace DFS\Invoices\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class InvoiceRequestContact extends JsonSerializableType
{
    /**
     * @var string $email Email address of the contact.
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var string $firstName First name of the contact.
     */
    #[JsonProperty('firstName')]
    public string $firstName;

    /**
     * @var string $lastName Last name of the contact.
     */
    #[JsonProperty('lastName')]
    public string $lastName;

    /**
     * @var ?string $phoneNumber Contact phone number.
     */
    #[JsonProperty('phoneNumber')]
    public ?string $phoneNumber;

    /**
     * @var ?string $companyName Company name associated with the contact.
     */
    #[JsonProperty('companyName')]
    public ?string $companyName;

    /**
     * @var ?string $website Website URL associated with the contact or company.
     */
    #[JsonProperty('website')]
    public ?string $website;

    /**
     * @var ?string $fullName Optional full name if formatted manually.
     */
    #[JsonProperty('fullName')]
    public ?string $fullName;

    /**
     * @param array{
     *   email: string,
     *   firstName: string,
     *   lastName: string,
     *   phoneNumber?: ?string,
     *   companyName?: ?string,
     *   website?: ?string,
     *   fullName?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->email = $values['email'];
        $this->firstName = $values['firstName'];
        $this->lastName = $values['lastName'];
        $this->phoneNumber = $values['phoneNumber'] ?? null;
        $this->companyName = $values['companyName'] ?? null;
        $this->website = $values['website'] ?? null;
        $this->fullName = $values['fullName'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
