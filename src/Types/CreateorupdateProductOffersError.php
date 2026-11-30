<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CreateorupdateProductOffersError extends JsonSerializableType
{
    /**
     * @var ?string $product The product identifier.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $action The action performed on the product.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?CreateorupdateProductOffersErrorError $error
     */
    #[JsonProperty('error')]
    public ?CreateorupdateProductOffersErrorError $error;

    /**
     * @param array{
     *   product?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     *   error?: ?CreateorupdateProductOffersErrorError,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->product = $values['product'] ?? null;
        $this->action = $values['action'] ?? null;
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
