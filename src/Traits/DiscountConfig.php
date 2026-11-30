<?php

namespace DFS\Traits;

use DFS\Types\DiscountConfigType;
use DFS\Types\DiscountConfigAmount;
use DFS\Core\Json\JsonProperty;

/**
 * Discount type and amount configuration.
 *
 * @property ?value-of<DiscountConfigType> $type
 * @property ?float $percent
 * @property ?DiscountConfigAmount $amount
 */
trait DiscountConfig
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
}
