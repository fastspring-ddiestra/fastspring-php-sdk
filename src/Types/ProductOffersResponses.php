<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Result of creating or updating the offers of one product.
 */
class ProductOffersResponses extends JsonSerializableType
{
    /**
     * @var ?string $product The product path ID.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $action The action performed.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the request.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @param array{
     *   product?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->action = $values['action'] ?? null;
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
