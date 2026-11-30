<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetProductPriceSuccessResponse extends JsonSerializableType
{
    /**
     * @var ?int $page The current page number of results.
     */
    #[JsonProperty('page')]
    public ?int $page;

    /**
     * @var ?int $limit The number of items per page.
     */
    #[JsonProperty('limit')]
    public ?int $limit;

    /**
     * @var ?array<GetProductPriceSuccessResponseProductsItem> $products
     */
    #[JsonProperty('products'), ArrayType([GetProductPriceSuccessResponseProductsItem::class])]
    public ?array $products;

    /**
     * @param array{
     *   page?: ?int,
     *   limit?: ?int,
     *   products?: ?array<GetProductPriceSuccessResponseProductsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->page = $values['page'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->products = $values['products'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
