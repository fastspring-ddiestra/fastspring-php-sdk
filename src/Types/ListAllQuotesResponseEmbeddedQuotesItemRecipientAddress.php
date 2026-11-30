<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Address of the quote recipient.
 */
class ListAllQuotesResponseEmbeddedQuotesItemRecipientAddress extends JsonSerializableType
{
    /**
     * @var ?string $addressLine1 First line of the address.
     */
    #[JsonProperty('addressLine1')]
    public ?string $addressLine1;

    /**
     * @var ?string $addressLine2 Second line of the address, if needed.
     */
    #[JsonProperty('addressLine2')]
    public ?string $addressLine2;

    /**
     * @var ?string $city City of the address.
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $country Country code or name.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?string $postalCode Postal or ZIP code for the address.
     */
    #[JsonProperty('postalCode')]
    public ?string $postalCode;

    /**
     * @var ?string $region State or region.
     */
    #[JsonProperty('region')]
    public ?string $region;

    /**
     * @param array{
     *   addressLine1?: ?string,
     *   addressLine2?: ?string,
     *   city?: ?string,
     *   country?: ?string,
     *   postalCode?: ?string,
     *   region?: ?string,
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
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
