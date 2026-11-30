<?php

namespace DFS\Quotes\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DFS\Core\Types\Union;

/**
 * Item definition for the quote.
 */
class UpdateQuoteRequestItemsItem extends JsonSerializableType
{
    /**
     * @var string $product Product identifier or name.
     */
    #[JsonProperty('product')]
    public string $product;

    /**
     * @var ?int $quantity Quantity of the product.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?float $unitListPrice List price per unit in base currency.
     */
    #[JsonProperty('unitListPrice')]
    public ?float $unitListPrice;

    /**
     * Custom key-value pairs to attach to this quote item. Use to carry per-item metadata (such as license type, seat count, or customer reference) into downstream fulfillment and order workflows.
     * Send as a JSON object with string values. Arrays, numbers, and booleans are rejected. A JSON-encoded string is accepted for backward compatibility, but new integrations should send an object.
     *
     * @var ?array<string, ?string> $attributes
     */
    #[JsonProperty('attributes'), ArrayType(['string' => new Union('string', 'null')])]
    public ?array $attributes;

    /**
     * @param array{
     *   product: string,
     *   quantity?: ?int,
     *   unitListPrice?: ?float,
     *   attributes?: ?array<string, ?string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->product = $values['product'];
        $this->quantity = $values['quantity'] ?? null;
        $this->unitListPrice = $values['unitListPrice'] ?? null;
        $this->attributes = $values['attributes'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
