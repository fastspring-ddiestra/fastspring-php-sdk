<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Address details used for invoice delivery and billing.
 */
class Address extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the address.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $addressLine1 Primary street address.
     */
    #[JsonProperty('addressLine1')]
    public ?string $addressLine1;

    /**
     * @var ?string $addressLine2 Secondary street address (e.g., suite or unit).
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
     * @var ?string $regionCustom Custom region string if region is not standardized.
     */
    #[JsonProperty('regionCustom')]
    public ?string $regionCustom;

    /**
     * @var ?string $addressServiceId Optional ID from an external address service.
     */
    #[JsonProperty('addressServiceId')]
    public ?string $addressServiceId;

    /**
     * @param array{
     *   id?: ?string,
     *   addressLine1?: ?string,
     *   addressLine2?: ?string,
     *   city?: ?string,
     *   region?: ?string,
     *   postalCode?: ?string,
     *   country?: ?string,
     *   regionCustom?: ?string,
     *   addressServiceId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->addressLine1 = $values['addressLine1'] ?? null;
        $this->addressLine2 = $values['addressLine2'] ?? null;
        $this->city = $values['city'] ?? null;
        $this->region = $values['region'] ?? null;
        $this->postalCode = $values['postalCode'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->regionCustom = $values['regionCustom'] ?? null;
        $this->addressServiceId = $values['addressServiceId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
