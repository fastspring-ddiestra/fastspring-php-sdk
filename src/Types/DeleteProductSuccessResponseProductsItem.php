<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class DeleteProductSuccessResponseProductsItem extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed to delete the product.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?string $product The product path ID that was deleted.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   product?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->product = $values['product'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
