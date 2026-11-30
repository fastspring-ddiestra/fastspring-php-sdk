<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class TaxGroup extends JsonSerializableType
{
    /**
     * @var string $country ISO 3166-1 alpha-2 country code.
     */
    #[JsonProperty('country')]
    public string $country;

    /**
     * @var string $currency ISO 4217 currency code for prices and taxes in this group.
     */
    #[JsonProperty('currency')]
    public string $currency;

    /**
     * @var ?string $zip Optional group-level postal/ZIP code.
     */
    #[JsonProperty('zip')]
    public ?string $zip;

    /**
     * @var array<TaxGroupItem> $items
     */
    #[JsonProperty('items'), ArrayType([TaxGroupItem::class])]
    public array $items;

    /**
     * @param array{
     *   country: string,
     *   currency: string,
     *   items: array<TaxGroupItem>,
     *   zip?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->country = $values['country'];
        $this->currency = $values['currency'];
        $this->zip = $values['zip'] ?? null;
        $this->items = $values['items'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
