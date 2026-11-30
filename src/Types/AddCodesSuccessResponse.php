<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class AddCodesSuccessResponse extends JsonSerializableType
{
    /**
     * @var ?string $coupon Path identifier of the coupon the codes were added to.
     */
    #[JsonProperty('coupon')]
    public ?string $coupon;

    /**
     * The codes as they were submitted in the request — echoed
     * verbatim, including any case variation.
     *
     * **Code handling**
     *
     * - **Request echo, not stored state:** This array reflects the
     *   request payload, not what was persisted. Codes are
     *   normalized to uppercase on storage, and duplicates
     *   (including case-insensitive duplicates) are silently
     *   deduped. The response is not a reliable indicator of what
     *   was actually stored.
     * - **Verification:** Call `GET /coupons/{coupon_id}/codes`
     *   after a write to confirm the stored codes.
     *
     * @var ?array<string> $codes
     */
    #[JsonProperty('codes'), ArrayType(['string'])]
    public ?array $codes;

    /**
     * @var ?value-of<AddCodesSuccessResponseResult> $result Indicates the operation succeeded.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @param array{
     *   coupon?: ?string,
     *   codes?: ?array<string>,
     *   result?: ?value-of<AddCodesSuccessResponseResult>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->coupon = $values['coupon'] ?? null;
        $this->codes = $values['codes'] ?? null;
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
