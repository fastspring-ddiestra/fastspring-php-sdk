<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItem extends JsonSerializableType
{
    /**
     * @var ?string $path Plan's product path.
     */
    #[JsonProperty('path')]
    public ?string $path;

    /**
     * @var ?string $interval Interval name (e.g., month, year).
     */
    #[JsonProperty('interval')]
    public ?string $interval;

    /**
     * @var ?int $intervalLength Number of intervals per billing cycle.
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItem> $prices Detailed price lines for each plan.
     */
    #[JsonProperty('prices'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItem::class])]
    public ?array $prices;

    /**
     * @param array{
     *   path?: ?string,
     *   interval?: ?string,
     *   intervalLength?: ?int,
     *   prices?: ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItemPricesItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->path = $values['path'] ?? null;
        $this->interval = $values['interval'] ?? null;
        $this->intervalLength = $values['intervalLength'] ?? null;
        $this->prices = $values['prices'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
