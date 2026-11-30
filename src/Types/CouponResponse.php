<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Full coupon details.
 */
class CouponResponse extends JsonSerializableType
{
    /**
     * @var ?string $coupon Unique coupon path identifier.
     */
    #[JsonProperty('coupon')]
    public ?string $coupon;

    /**
     * @var ?DiscountResponseConfig $discount
     */
    #[JsonProperty('discount')]
    public ?DiscountResponseConfig $discount;

    /**
     * @var ?int $discountPeriodCount Number of billing periods the discount applies to. `null` means unlimited.
     */
    #[JsonProperty('discountPeriodCount')]
    public ?int $discountPeriodCount;

    /**
     * Indicates the discount applies starting in the first billing
     * period.
     *
     * **Note:** Only present in the response when `true`. Absence
     * of this field indicates `false`.
     *
     * @var ?bool $applyDiscountImmediately
     */
    #[JsonProperty('applyDiscountImmediately')]
    public ?bool $applyDiscountImmediately;

    /**
     * @var ?bool $combine Indicates whether this discount stacks with other active discounts.
     */
    #[JsonProperty('combine')]
    public ?bool $combine;

    /**
     * **(Beta)** Indicates the discount applies to the entire order
     * subtotal. Only returned for coupons created by accounts enrolled
     * in the closed Order-Level Coupons beta.
     *
     * **Note:** Only present in the response when `true`. Absence
     * of this field indicates `false`.
     *
     * @var ?bool $orderLevelDiscount
     */
    #[JsonProperty('orderLevelDiscount')]
    public ?bool $orderLevelDiscount;

    /**
     * @var ?array<string, string> $reason Localized discount description. Returns `{}` when no reason is configured.
     */
    #[JsonProperty('reason'), ArrayType(['string' => 'string'])]
    public ?array $reason;

    /**
     * Maximum number of times this discount can be applied. Returns
     * as a string. `""` means unlimited.
     *
     * **Note:** Sending `limit: 0` on create or update is stored
     * and returned as `""`.
     *
     * @var ?string $limit
     */
    #[JsonProperty('limit')]
    public ?string $limit;

    /**
     * @var ?CouponResponseAvailable $available Active date range for the coupon. Returns `{}` when no date restrictions are configured.
     */
    #[JsonProperty('available')]
    public ?CouponResponseAvailable $available;

    /**
     * Coupon codes associated with this coupon.
     *
     * **Code handling**
     *
     * - **Case:** Codes are normalized to uppercase on storage. A
     *   code submitted as `summer10` is stored and returned as
     *   `SUMMER10`. Case is not preserved — treat the uppercased
     *   form as canonical.
     * - **Pagination:** Limited to 1,000 items on this endpoint.
     *   Use `GET /coupons/{coupon_id}/codes` to retrieve the
     *   full list for coupons with more than 1,000 codes.
     *
     * @var ?array<string> $codes
     */
    #[JsonProperty('codes'), ArrayType(['string'])]
    public ?array $codes;

    /**
     * @var ?array<mixed> $products Product path identifiers this discount applies to. Returns an empty array if the discount applies to all products. Returns full product objects when the `expand` query parameter is `true`.
     */
    #[JsonProperty('products'), ArrayType(['mixed'])]
    public ?array $products;

    /**
     * @param array{
     *   coupon?: ?string,
     *   discount?: ?DiscountResponseConfig,
     *   discountPeriodCount?: ?int,
     *   applyDiscountImmediately?: ?bool,
     *   combine?: ?bool,
     *   orderLevelDiscount?: ?bool,
     *   reason?: ?array<string, string>,
     *   limit?: ?string,
     *   available?: ?CouponResponseAvailable,
     *   codes?: ?array<string>,
     *   products?: ?array<mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->coupon = $values['coupon'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->discountPeriodCount = $values['discountPeriodCount'] ?? null;
        $this->applyDiscountImmediately = $values['applyDiscountImmediately'] ?? null;
        $this->combine = $values['combine'] ?? null;
        $this->orderLevelDiscount = $values['orderLevelDiscount'] ?? null;
        $this->reason = $values['reason'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->available = $values['available'] ?? null;
        $this->codes = $values['codes'] ?? null;
        $this->products = $values['products'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
