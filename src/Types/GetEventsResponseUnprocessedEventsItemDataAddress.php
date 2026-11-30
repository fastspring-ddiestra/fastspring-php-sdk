<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Address details associated with the account.
 */
class GetEventsResponseUnprocessedEventsItemDataAddress extends JsonSerializableType
{
    /**
     * @var ?string $addressLine1 Address line 1 (e.g., street, PO box, or company name).
     */
    #[JsonProperty('addressLine1')]
    public ?string $addressLine1;

    /**
     * @var ?string $addressLine2 Address line 2 (e.g., apartment, suite, unit, or building).
     */
    #[JsonProperty('addressLine2')]
    public ?string $addressLine2;

    /**
     * @var ?string $city City, district, suburb, town, or village.
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $country Two-letter country code.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?string $postalCode ZIP or postal code.
     */
    #[JsonProperty('postalCode')]
    public ?string $postalCode;

    /**
     * @var ?string $region Region code (<a href="https://en.wikipedia.org/wiki/ISO_3166-2">ISO 3166-2</a>).
     */
    #[JsonProperty('region')]
    public ?string $region;

    /**
     * @var ?string $regionCustom Custom region if not in predefined regions.
     */
    #[JsonProperty('regionCustom')]
    public ?string $regionCustom;

    /**
     * @var ?string $company Company or account name.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @param array{
     *   addressLine1?: ?string,
     *   addressLine2?: ?string,
     *   city?: ?string,
     *   country?: ?string,
     *   postalCode?: ?string,
     *   region?: ?string,
     *   regionCustom?: ?string,
     *   company?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->addressLine1 = $values['addressLine1'] ?? null;
        $this->addressLine2 = $values['addressLine2'] ?? null;
        $this->city = $values['city'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->postalCode = $values['postalCode'] ?? null;
        $this->region = $values['region'] ?? null;
        $this->regionCustom = $values['regionCustom'] ?? null;
        $this->company = $values['company'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
