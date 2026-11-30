<?php

namespace DFS\Coupons\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class ListCouponsResponse extends JsonSerializableType
{
    /**
     * @var ?array<string> $coupons Array of coupon path identifiers.
     */
    #[JsonProperty('coupons'), ArrayType(['string'])]
    public ?array $coupons;

    /**
     * @param array{
     *   coupons?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->coupons = $values['coupons'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
