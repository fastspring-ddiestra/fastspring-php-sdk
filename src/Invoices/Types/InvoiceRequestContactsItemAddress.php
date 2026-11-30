<?php

namespace DFS\Invoices\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class InvoiceRequestContactsItemAddress extends JsonSerializableType
{
    /**
     * @var ?string $addressLine1 Primary street address.
     */
    #[JsonProperty('addressLine1')]
    public ?string $addressLine1;

    /**
     * @var ?string $addressLine2 Additional address info (suite, floor, etc.).
     */
    #[JsonProperty('addressLine2')]
    public ?string $addressLine2;

    /**
     * @var ?string $city City or locality.
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $region State, province, or region.
     */
    #[JsonProperty('region')]
    public ?string $region;

    /**
     * @var ?string $postalCode Postal or ZIP code.
     */
    #[JsonProperty('postalCode')]
    public ?string $postalCode;

    /**
     * @var ?string $country Country code in ISO 3166-1 alpha-2 format.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @param array{
     *   addressLine1?: ?string,
     *   addressLine2?: ?string,
     *   city?: ?string,
     *   region?: ?string,
     *   postalCode?: ?string,
     *   country?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->addressLine1 = $values['addressLine1'] ?? null;
        $this->addressLine2 = $values['addressLine2'] ?? null;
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
