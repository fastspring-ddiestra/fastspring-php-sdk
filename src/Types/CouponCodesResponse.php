<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class CouponCodesResponse extends JsonSerializableType
{
    /**
     * @var ?string $coupon Path identifier of the coupon.
     */
    #[JsonProperty('coupon')]
    public ?string $coupon;

    /**
     * All coupon codes associated with the coupon.
     *
     * **Note:** Codes are normalized to uppercase on storage and are
     * always returned in uppercase, regardless of the case used when
     * they were submitted.
     *
     * @var ?array<string> $codes
     */
    #[JsonProperty('codes'), ArrayType(['string'])]
    public ?array $codes;

    /**
     * @param array{
     *   coupon?: ?string,
     *   codes?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->coupon = $values['coupon'] ?? null;
        $this->codes = $values['codes'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
