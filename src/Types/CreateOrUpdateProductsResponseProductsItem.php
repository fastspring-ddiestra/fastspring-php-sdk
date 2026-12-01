<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CreateOrUpdateProductsResponseProductsItem extends JsonSerializableType
{
    /**
     * @var ?string $product The product identifier.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $action The action performed on the product, `product.create` or `product.update`.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $createdId The unique identifier of the product. Present when `action` is `product.create`.
     */
    #[JsonProperty('created.id')]
    public ?string $createdId;

    /**
     * @var ?string $updatedId The unique identifier of the product. Present when `action` is `product.update`.
     */
    #[JsonProperty('updated.id')]
    public ?string $updatedId;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @param array{
     *   product?: ?string,
     *   action?: ?string,
     *   createdId?: ?string,
     *   updatedId?: ?string,
     *   result?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->createdId = $values['createdId'] ?? null;
        $this->updatedId = $values['updatedId'] ?? null;
        $this->result = $values['result'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
