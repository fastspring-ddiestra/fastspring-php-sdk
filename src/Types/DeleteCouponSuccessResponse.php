<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class DeleteCouponSuccessResponse extends JsonSerializableType
{
    /**
     * @var ?string $coupon Path identifier of the deleted coupon.
     */
    #[JsonProperty('coupon')]
    public ?string $coupon;

    /**
     * @var ?string $action The operation performed. Returned as the literal string `delete coupon` (with a space), not `coupon.delete`.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?value-of<DeleteCouponSuccessResponseResult> $result Indicates the operation succeeded.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @param array{
     *   coupon?: ?string,
     *   action?: ?string,
     *   result?: ?value-of<DeleteCouponSuccessResponseResult>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->coupon = $values['coupon'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
