<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetAllOffersforProductByOfferTypeSuccessResponseProductsItem extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed to retrieve the offers.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?string $product The product path ID.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?array<GetAllOffersforProductByOfferTypeSuccessResponseProductsItemOffersItem> $offers
     */
    #[JsonProperty('offers'), ArrayType([GetAllOffersforProductByOfferTypeSuccessResponseProductsItemOffersItem::class])]
    public ?array $offers;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   product?: ?string,
     *   offers?: ?array<GetAllOffersforProductByOfferTypeSuccessResponseProductsItemOffersItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->product = $values['product'] ?? null;
        $this->offers = $values['offers'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
