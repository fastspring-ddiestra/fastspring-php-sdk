<?php

namespace DFS\Accounts\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Account holder address information
 */
class UpdateOneAccountRequestAddress extends JsonSerializableType
{
    /**
     * @var ?string $addressLine1
     */
    #[JsonProperty('addressLine1')]
    public ?string $addressLine1;

    /**
     * @var ?string $addressLine2
     */
    #[JsonProperty('addressLine2')]
    public ?string $addressLine2;

    /**
     * @var ?string $city
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $region Region code, for example a US state (TX).
     */
    #[JsonProperty('region')]
    public ?string $region;

    /**
     * @var ?string $regionCustom Free-text region, for countries without region codes.
     */
    #[JsonProperty('regionCustom')]
    public ?string $regionCustom;

    /**
     * @var ?string $country Two-letter ISO country code
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?string $postalCode
     */
    #[JsonProperty('postalCode')]
    public ?string $postalCode;

    /**
     * @param array{
     *   addressLine1?: ?string,
     *   addressLine2?: ?string,
     *   city?: ?string,
     *   region?: ?string,
     *   regionCustom?: ?string,
     *   country?: ?string,
     *   postalCode?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->addressLine1 = $values['addressLine1'] ?? null;
        $this->addressLine2 = $values['addressLine2'] ?? null;
        $this->city = $values['city'] ?? null;
        $this->region = $values['region'] ?? null;
        $this->regionCustom = $values['regionCustom'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->postalCode = $values['postalCode'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
