<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ConvertExpiredTrialWithoutPaymentMethodResponseItemsItem extends JsonSerializableType
{
    /**
     * @var ?string $product Unique identifier to reference a specific product, also known as the product path ID.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?int $quantity Quantity of the product.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @param array{
     *   product?: ?string,
     *   quantity?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
