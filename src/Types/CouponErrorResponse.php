<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Returned for validation failures and request errors.
 *
 * **Note:** These errors return `200 OK`. Always check the `result`
 * field rather than relying on the HTTP status code alone.
 */
class CouponErrorResponse extends JsonSerializableType
{
    /**
     * @var ?string $coupon Path identifier of the coupon relevant to the error.
     */
    #[JsonProperty('coupon')]
    public ?string $coupon;

    /**
     * @var ?string $action The operation that was attempted.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?value-of<CouponErrorResponseResult> $result Indicates the operation failed.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?string $error Description of why the request failed.
     */
    #[JsonProperty('error')]
    public ?string $error;

    /**
     * @param array{
     *   coupon?: ?string,
     *   action?: ?string,
     *   result?: ?value-of<CouponErrorResponseResult>,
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
