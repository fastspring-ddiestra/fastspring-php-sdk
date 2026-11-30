<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Address details of the recipient.
 */
class SubscriptionEntriesResponseRecipientAddress extends JsonSerializableType
{
    /**
     * @var ?string $city City of the recipient's address.
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $regionCode State or region code.
     */
    #[JsonProperty('regionCode')]
    public ?string $regionCode;

    /**
     * @var ?string $regionDisplay Display name of the state or region.
     */
    #[JsonProperty('regionDisplay')]
    public ?string $regionDisplay;

    /**
     * @var ?string $region Region name.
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
     * @var ?string $display Full formatted address.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @param array{
     *   city?: ?string,
     *   regionCode?: ?string,
     *   regionDisplay?: ?string,
     *   region?: ?string,
     *   postalCode?: ?string,
     *   country?: ?string,
     *   display?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->city = $values['city'] ?? null;
        $this->regionCode = $values['regionCode'] ?? null;
        $this->regionDisplay = $values['regionDisplay'] ?? null;
        $this->region = $values['region'] ?? null;
        $this->postalCode = $values['postalCode'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->display = $values['display'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
