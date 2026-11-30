<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details of the items in the proforma invoice.
 */
class ProformaCreateInvoiceResponseItems extends JsonSerializableType
{
    /**
     * @var ?string $subscription Unique identifier for the subscription.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $product The product identifier code.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?int $quantity The new quantity for the subscription.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?ProformaCreateInvoiceResponseItemsPrice $price Price details.
     */
    #[JsonProperty('price')]
    public ?ProformaCreateInvoiceResponseItemsPrice $price;

    /**
     * @param array{
     *   subscription?: ?string,
     *   product?: ?string,
     *   quantity?: ?int,
     *   price?: ?ProformaCreateInvoiceResponseItemsPrice,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
        $this->product = $values['product'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->price = $values['price'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
