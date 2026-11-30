<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Detailed breakdown of the item's pricing.
 */
class ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetail extends JsonSerializableType
{
    /**
     * @var ?string $path Identifier or path for this item's pricing context.
     */
    #[JsonProperty('path')]
    public ?string $path;

    /**
     * @var ?int $quantity Quantity used for this price detail.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItem> $plans Array of plan objects associated with pricing.
     */
    #[JsonProperty('plans'), ArrayType([ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItem::class])]
    public ?array $plans;

    /**
     * @param array{
     *   path?: ?string,
     *   quantity?: ?int,
     *   plans?: ?array<ListAllQuotesResponseEmbeddedQuotesItemItemsItemPriceDetailPlansItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->path = $values['path'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->plans = $values['plans'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
