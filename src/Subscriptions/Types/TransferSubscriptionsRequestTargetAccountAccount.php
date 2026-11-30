<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class TransferSubscriptionsRequestTargetAccountAccount extends JsonSerializableType
{
    /**
     * @var ?string $firstName First name of the target account owner.
     */
    #[JsonProperty('firstName')]
    public ?string $firstName;

    /**
     * @var ?string $lastName Last name of the target account owner.
     */
    #[JsonProperty('lastName')]
    public ?string $lastName;

    /**
     * @var ?string $company Company name for the target account owner.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?string $phone Phone number for the target account owner.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?string $language Spoken language for the account owner (<a href="https://en.wikipedia.org/wiki/List_of_ISO_639_language_codes">two-letter language code - ISO 639</a>).
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var TransferSubscriptionsRequestTargetAccountAccountAddress $address
     */
    #[JsonProperty('address')]
    public TransferSubscriptionsRequestTargetAccountAccountAddress $address;

    /**
     * @param array{
     *   address: TransferSubscriptionsRequestTargetAccountAccountAddress,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   company?: ?string,
     *   phone?: ?string,
     *   language?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->company = $values['company'] ?? null;
        $this->phone = $values['phone'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->address = $values['address'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
