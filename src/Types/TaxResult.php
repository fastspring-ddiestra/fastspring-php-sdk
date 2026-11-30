<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DFS\Core\Types\Union;

/**
 * Preview output for a single region (country + currency).
 */
class TaxResult extends JsonSerializableType
{
    /**
     * @var ?string $country ISO 3166-1 alpha-2 country code for this result group.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?string $currency ISO 4217 currency code used for amounts in this group.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $zip Group-level postal/ZIP code (if provided in the request).
     */
    #[JsonProperty('zip')]
    public ?string $zip;

    /**
     * @var ?int $totalGroupItems Number of items evaluated in this group (pre-pagination).
     */
    #[JsonProperty('totalGroupItems')]
    public ?int $totalGroupItems;

    /**
     * @var ?array<(
     *    TaxResultItemSuccess
     *   |TaxResultItemError
     * )> $items One entry per requested item (aligned to the input order within the group).
     */
    #[JsonProperty('items'), ArrayType([new Union(TaxResultItemSuccess::class, TaxResultItemError::class)])]
    public ?array $items;

    /**
     * @param array{
     *   country?: ?string,
     *   currency?: ?string,
     *   zip?: ?string,
     *   totalGroupItems?: ?int,
     *   items?: ?array<(
     *    TaxResultItemSuccess
     *   |TaxResultItemError
     * )>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->country = $values['country'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->zip = $values['zip'] ?? null;
        $this->totalGroupItems = $values['totalGroupItems'] ?? null;
        $this->items = $values['items'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
