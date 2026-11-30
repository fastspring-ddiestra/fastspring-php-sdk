<?php

namespace DFS\Returns\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class PostReturnsRequestReturnsItemItemsItem extends JsonSerializableType
{
    /**
     * @var string $product Unique product path ID of the item.
     */
    #[JsonProperty('product')]
    public string $product;

    /**
     * @var ?float $amount Amount for partial refunds. Decimal values are accepted for most currencies.
     */
    #[JsonProperty('amount')]
    public ?float $amount;

    /**
     * @param array{
     *   product: string,
     *   amount?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->product = $values['product'];
        $this->amount = $values['amount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
