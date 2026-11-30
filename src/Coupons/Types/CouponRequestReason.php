<?php

namespace DFS\Coupons\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Localized description of the discount, visible to customers at
 * checkout. Provide each translation as a key-value pair using the
 * ISO 639-1 language code as the key (e.g. `en`, `de`, `fr`).
 */
class CouponRequestReason extends JsonSerializableType
{
    /**
     * @var ?string $en English localization.
     */
    #[JsonProperty('en')]
    public ?string $en;

    /**
     * @param array{
     *   en?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->en = $values['en'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
