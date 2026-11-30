<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetProductsOffersErrorResponse400ProductsItem extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed to retrieve the offers.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $product The product path ID.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?GetProductsOffersErrorResponse400ProductsItemError $error
     */
    #[JsonProperty('error')]
    public ?GetProductsOffersErrorResponse400ProductsItemError $error;

    /**
     * @param array{
     *   action?: ?string,
     *   product?: ?string,
     *   result?: ?string,
     *   error?: ?GetProductsOffersErrorResponse400ProductsItemError,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->product = $values['product'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
