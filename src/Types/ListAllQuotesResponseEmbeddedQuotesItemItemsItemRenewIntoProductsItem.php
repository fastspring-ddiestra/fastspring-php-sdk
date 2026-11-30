<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details of the product that this item renews into.
 */
class ListAllQuotesResponseEmbeddedQuotesItemItemsItemRenewIntoProductsItem extends JsonSerializableType
{
    /**
     * @var ?string $renewIntoProductId Product ID into which the item renews.
     */
    #[JsonProperty('renewIntoProductId')]
    public ?string $renewIntoProductId;

    /**
     * @var ?string $renewIntoPath Path or identifier for the renewing product.
     */
    #[JsonProperty('renewIntoPath')]
    public ?string $renewIntoPath;

    /**
     * @var ?float $renewIntoPrice Price for the renewing product.
     */
    #[JsonProperty('renewIntoPrice')]
    public ?float $renewIntoPrice;

    /**
     * @var ?string $renewIntoPeriod Period for the renewing product (e.g., Weekly, Monthly).
     */
    #[JsonProperty('renewIntoPeriod')]
    public ?string $renewIntoPeriod;

    /**
     * @var ?int $renewIntoLevel Level or tier for the renewal.
     */
    #[JsonProperty('renewIntoLevel')]
    public ?int $renewIntoLevel;

    /**
     * @var ?string $renewIntoIntervalCount Interval count for the renewal (e.g., "2" months).
     */
    #[JsonProperty('renewIntoIntervalCount')]
    public ?string $renewIntoIntervalCount;

    /**
     * @var ?string $renewIntoUpcomingProduct Upcoming product name or handle after renewal.
     */
    #[JsonProperty('renewIntoUpcomingProduct')]
    public ?string $renewIntoUpcomingProduct;

    /**
     * @param array{
     *   renewIntoProductId?: ?string,
     *   renewIntoPath?: ?string,
     *   renewIntoPrice?: ?float,
     *   renewIntoPeriod?: ?string,
     *   renewIntoLevel?: ?int,
     *   renewIntoIntervalCount?: ?string,
     *   renewIntoUpcomingProduct?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->renewIntoProductId = $values['renewIntoProductId'] ?? null;
        $this->renewIntoPath = $values['renewIntoPath'] ?? null;
        $this->renewIntoPrice = $values['renewIntoPrice'] ?? null;
        $this->renewIntoPeriod = $values['renewIntoPeriod'] ?? null;
        $this->renewIntoLevel = $values['renewIntoLevel'] ?? null;
        $this->renewIntoIntervalCount = $values['renewIntoIntervalCount'] ?? null;
        $this->renewIntoUpcomingProduct = $values['renewIntoUpcomingProduct'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
