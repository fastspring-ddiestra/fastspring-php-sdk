<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Customer address.
 */
class ProformaCreateInvoiceResponseContactAddress extends JsonSerializableType
{
    /**
     * @var ?string $accountId Account ID of the customer.
     */
    #[JsonProperty('accountId')]
    public ?string $accountId;

    /**
     * @var ?string $addressLine1 First line of the address.
     */
    #[JsonProperty('addressLine1')]
    public ?string $addressLine1;

    /**
     * @var ?string $city City of the address.
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $region Region or state of the address.
     */
    #[JsonProperty('region')]
    public ?string $region;

    /**
     * @var ?string $postalCode Postal code of the address.
     */
    #[JsonProperty('postalCode')]
    public ?string $postalCode;

    /**
     * @var ?string $country Country of the address.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @param array{
     *   accountId?: ?string,
     *   addressLine1?: ?string,
     *   city?: ?string,
     *   region?: ?string,
     *   postalCode?: ?string,
     *   country?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->accountId = $values['accountId'] ?? null;
        $this->addressLine1 = $values['addressLine1'] ?? null;
        $this->city = $values['city'] ?? null;
        $this->region = $values['region'] ?? null;
        $this->postalCode = $values['postalCode'] ?? null;
        $this->country = $values['country'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
