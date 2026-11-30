<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Address information associated with the order.
 */
class GetOrdersByIdAddress extends JsonSerializableType
{
    /**
     * @var ?string $city City, district, suburb, town, or village.
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $regionCode Two-letter ISO code of the US state.
     */
    #[JsonProperty('regionCode')]
    public ?string $regionCode;

    /**
     * @var ?string $regionDisplay State or region, formatted for display.
     */
    #[JsonProperty('regionDisplay')]
    public ?string $regionDisplay;

    /**
     * @var ?string $region State or region.
     */
    #[JsonProperty('region')]
    public ?string $region;

    /**
     * @var ?string $postalCode ZIP or postal code.
     */
    #[JsonProperty('postalCode')]
    public ?string $postalCode;

    /**
     * @var ?string $country Two-letter country code.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?string $display String of address information formatted for display.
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
