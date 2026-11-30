<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetAllProductPriceSuccessResponse extends JsonSerializableType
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
     * @var ?int $nextPage The next page number of results returned.
     */
    #[JsonProperty('nextPage')]
    public ?int $nextPage;

    /**
     * @var ?array<GetAllProductPriceSuccessResponseProductsItem> $products
     */
    #[JsonProperty('products'), ArrayType([GetAllProductPriceSuccessResponseProductsItem::class])]
    public ?array $products;

    /**
     * @param array{
     *   page?: ?int,
     *   limit?: ?int,
     *   nextPage?: ?int,
     *   products?: ?array<GetAllProductPriceSuccessResponseProductsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->page = $values['page'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->nextPage = $values['nextPage'] ?? null;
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
