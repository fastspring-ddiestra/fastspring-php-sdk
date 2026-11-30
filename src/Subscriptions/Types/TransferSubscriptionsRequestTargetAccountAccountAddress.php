<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class TransferSubscriptionsRequestTargetAccountAccountAddress extends JsonSerializableType
{
    /**
     * @var ?string $line1 Address line 1 (e.g., street, PO box, or company name).
     */
    #[JsonProperty('line1')]
    public ?string $line1;

    /**
     * @var ?string $city City, district, or suburb for the address.
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $region State, province, or region for the address. Some validations are applied for countries like USA, Canada, and Australia.
     */
    #[JsonProperty('region')]
    public ?string $region;

    /**
     * @var ?string $country Country code for the address (<a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2">two-letter country code - ISO 3166-1 alpha-2</a>).
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?string $postalCode Postal or ZIP code for the address.
     */
    #[JsonProperty('postalCode')]
    public ?string $postalCode;

    /**
     * @param array{
     *   line1?: ?string,
     *   city?: ?string,
     *   region?: ?string,
     *   country?: ?string,
     *   postalCode?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->line1 = $values['line1'] ?? null;
        $this->city = $values['city'] ?? null;
        $this->region = $values['region'] ?? null;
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
