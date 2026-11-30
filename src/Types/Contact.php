<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Contact details used in invoice communication and processing.
 */
class Contact extends JsonSerializableType
{
    /**
     * @var ?string $id Unique ID for the contact.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $email Email address of the contact.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $firstName First name of the contact.
     */
    #[JsonProperty('firstName')]
    public ?string $firstName;

    /**
     * @var ?string $lastName Last name of the contact.
     */
    #[JsonProperty('lastName')]
    public ?string $lastName;

    /**
     * @var ?string $fullName Full name of the contact (if applicable).
     */
    #[JsonProperty('fullName')]
    public ?string $fullName;

    /**
     * @var ?string $companyName Company name this contact represents.
     */
    #[JsonProperty('companyName')]
    public ?string $companyName;

    /**
     * @var ?string $phoneNumber Contact's phone number.
     */
    #[JsonProperty('phoneNumber')]
    public ?string $phoneNumber;

    /**
     * @var ?string $website Website URL for the contact or company.
     */
    #[JsonProperty('website')]
    public ?string $website;

    /**
     * @var ?string $contactType Role of the contact in the invoice (e.g., SHIP-TO, BILL-TO, PAYMENT_FACILITATOR).
     */
    #[JsonProperty('contactType')]
    public ?string $contactType;

    /**
     * @var ?string $contactServiceId Optional reference to an external service’s contact ID.
     */
    #[JsonProperty('contactServiceId')]
    public ?string $contactServiceId;

    /**
     * @var ?string $contactOrganizationId Optional reference to an external service’s organization ID.
     */
    #[JsonProperty('contactOrganizationId')]
    public ?string $contactOrganizationId;

    /**
     * @param array{
     *   id?: ?string,
     *   email?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   fullName?: ?string,
     *   companyName?: ?string,
     *   phoneNumber?: ?string,
     *   website?: ?string,
     *   contactType?: ?string,
     *   contactServiceId?: ?string,
     *   contactOrganizationId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->fullName = $values['fullName'] ?? null;
        $this->companyName = $values['companyName'] ?? null;
        $this->phoneNumber = $values['phoneNumber'] ?? null;
        $this->website = $values['website'] ?? null;
        $this->contactType = $values['contactType'] ?? null;
        $this->contactServiceId = $values['contactServiceId'] ?? null;
        $this->contactOrganizationId = $values['contactOrganizationId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
