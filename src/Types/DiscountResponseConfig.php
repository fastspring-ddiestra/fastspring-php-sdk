<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Traits\DiscountConfig;
use DFS\Traits\MultiDiscountInfo;

class DiscountResponseConfig extends JsonSerializableType
{
    use DiscountConfig;
    use MultiDiscountInfo;


    /**
     * @param array{
     *   type?: ?value-of<DiscountConfigType>,
     *   percent?: ?float,
     *   amount?: ?DiscountConfigAmount,
     *   hasMultipleDiscounts?: ?bool,
     *   discounts?: ?array<MultiDiscountTier>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->percent = $values['percent'] ?? null;
        $this->amount = $values['amount'] ?? null;
        $this->hasMultipleDiscounts = $values['hasMultipleDiscounts'] ?? null;
        $this->discounts = $values['discounts'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
