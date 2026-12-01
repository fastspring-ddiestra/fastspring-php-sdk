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
     * `success`, or `error` when the operation failed. These errors return `200 OK` with the
     * reason in `error`: always check `result`.
     *
     * @var ?value-of<DeleteCouponSuccessResponseResult> $result
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?string $error Why the operation failed. Present only when `result` is `error`.
     */
    #[JsonProperty('error')]
    public ?string $error;

    /**
     * @param array{
     *   coupon?: ?string,
     *   action?: ?string,
     *   result?: ?value-of<DeleteCouponSuccessResponseResult>,
     *   error?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->coupon = $values['coupon'] ?? null;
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
