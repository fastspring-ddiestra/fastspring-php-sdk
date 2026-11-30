<?php

namespace DFS\Coupons\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class AddCodesRequest extends JsonSerializableType
{
    /**
     * Coupon codes to add to the coupon.
     *
     * **Code handling**
     *
     * - **Case:** Codes are normalized to uppercase on storage.
     *   `summer10` and `SUMMER10` are stored as the same code.
     * - **Duplicates:** Duplicate codes within a single request do
     *   not cause the request to be rejected. The API accepts the
     *   request, returns `result: success`, and echoes every
     *   submitted code verbatim in the response. However, storage
     *   silently dedupes (case-insensitively) to a single entry per
     *   unique code. Call `GET /coupons/{coupon_id}/codes`
     *   after the write to confirm the stored state.
     * - **Format:** Alphanumeric characters, hyphens, and
     *   underscores only. Spaces and other special characters are
     *   rejected.
     *
     * @var array<string> $codes
     */
    #[JsonProperty('codes'), ArrayType(['string'])]
    public array $codes;

    /**
     * @param array{
     *   codes: array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->codes = $values['codes'];
    }
}
