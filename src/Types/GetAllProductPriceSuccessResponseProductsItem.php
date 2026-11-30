<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetAllProductPriceSuccessResponseProductsItem extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed to retrieve the pricing.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?string $product The product path identifier.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?GetAllProductPriceSuccessResponseProductsItemPricing $pricing Pricing details for the product in different regions.
     */
    #[JsonProperty('pricing')]
    public ?GetAllProductPriceSuccessResponseProductsItemPricing $pricing;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   product?: ?string,
     *   pricing?: ?GetAllProductPriceSuccessResponseProductsItemPricing,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->product = $values['product'] ?? null;
        $this->pricing = $values['pricing'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
