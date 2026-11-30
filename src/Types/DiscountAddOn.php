<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Discount applied to a subscription, note: it is a bit different from DiscountApplied.
 */
class DiscountAddOn extends JsonSerializableType
{
    /**
     * @var ?bool $applyDiscountImmediately Indicates if the discount is applied immediately.
     */
    #[JsonProperty('applyDiscountImmediately')]
    public ?bool $applyDiscountImmediately;

    /**
     * @var ?string $discountPath Path to the discount source, either product path or coupon code.
     */
    #[JsonProperty('discountPath')]
    public ?string $discountPath;

    /**
     * @var ?string $discountDuration Duration of the discount in billing periods. Null if indefinite.
     */
    #[JsonProperty('discountDuration')]
    public ?string $discountDuration;

    /**
     * @var ?float $percentValue Percentage value of the discount.
     */
    #[JsonProperty('percentValue')]
    public ?float $percentValue;

    /**
     * @var ?float $discountValue Fixed amount discount value.
     */
    #[JsonProperty('discountValue')]
    public ?float $discountValue;

    /**
     * @param array{
     *   applyDiscountImmediately?: ?bool,
     *   discountPath?: ?string,
     *   discountDuration?: ?string,
     *   percentValue?: ?float,
     *   discountValue?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->applyDiscountImmediately = $values['applyDiscountImmediately'] ?? null;
        $this->discountPath = $values['discountPath'] ?? null;
        $this->discountDuration = $values['discountDuration'] ?? null;
        $this->percentValue = $values['percentValue'] ?? null;
        $this->discountValue = $values['discountValue'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
