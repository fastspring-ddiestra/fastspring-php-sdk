<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Discount type and amount configuration.
 */
class DiscountConfig extends JsonSerializableType
{
    /**
     * @var ?value-of<DiscountConfigType> $type Discount type. **(Beta)** Must be `flat` when `orderLevelDiscount` is `true`.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?float $percent Percentage amount to discount. Required when `type` is `percent`. Decimal values are accepted.
     */
    #[JsonProperty('percent')]
    public ?float $percent;

    /**
     * @var ?DiscountConfigAmount $amount Per-currency flat discount amounts. Required when `type` is `flat`. All values must be greater than `0`.
     */
    #[JsonProperty('amount')]
    public ?DiscountConfigAmount $amount;

    /**
     * @param array{
     *   type?: ?value-of<DiscountConfigType>,
     *   percent?: ?float,
     *   amount?: ?DiscountConfigAmount,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->percent = $values['percent'] ?? null;
        $this->amount = $values['amount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
