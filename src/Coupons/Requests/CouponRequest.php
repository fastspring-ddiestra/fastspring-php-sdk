<?php

namespace DFS\Coupons\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Types\DiscountConfig;
use DFS\Types\MultiDiscountTier;
use DFS\Core\Types\ArrayType;
use DFS\Coupons\Types\CouponRequestReason;
use DFS\Types\Availability;

class CouponRequest extends JsonSerializableType
{
    /**
     * @var string $coupon Unique coupon path identifier. Accepts alphanumeric characters, hyphens, and underscores only.
     */
    #[JsonProperty('coupon')]
    public string $coupon;

    /**
     * **(Beta)** Applies the discount to the entire order subtotal
     * rather than individual line items. The discount is proportionally
     * allocated across eligible items, excluding add-ons and fees.
     * Taxes are calculated after the discount is applied.
     *
     * **This field is part of the closed, invite-only Order-Level
     * Coupons beta.** Only accounts enrolled in the beta can set this
     * field to `true`.
     *
     * When `true`, the following values are server-enforced regardless
     * of what is sent in the request:
     *
     * | Field | Enforced value |
     * |---|---|
     * | `combine` | `true` |
     * | `applyDiscountImmediately` | `true` |
     * | `discountPeriodCount` | `1` |
     *
     * The `discount.type` must be `flat` when `orderLevelDiscount`
     * is `true`.
     *
     * @var ?bool $orderLevelDiscount
     */
    #[JsonProperty('orderLevelDiscount')]
    public ?bool $orderLevelDiscount;

    /**
     * Enables multi-tier discount mode for tiered subscription offers.
     * When `true`, the `discounts` array is required in place of the
     * `discount` object. Cannot be `true` if `orderLevelDiscount`
     * is `true`.
     *
     * @var ?bool $hasMultiDiscount
     */
    #[JsonProperty('hasMultiDiscount')]
    public ?bool $hasMultiDiscount;

    /**
     * @var ?DiscountConfig $discount
     */
    #[JsonProperty('discount')]
    public ?DiscountConfig $discount;

    /**
     * Array of multi-tier discount configurations. Required when
     * `hasMultiDiscount` is `true`. Tiers are automatically sorted
     * descending by duration.
     *
     * Constraints:
     * - Must contain between 2 and 25 tiers.
     * - A product path may only appear in one tier.
     * - At most one tier may omit the `products` array (applies to
     *   all products).
     *
     * @var ?array<MultiDiscountTier> $discounts
     */
    #[JsonProperty('discounts'), ArrayType([MultiDiscountTier::class])]
    public ?array $discounts;

    /**
     * Number of billing periods the discount applies to. Accepts
     * values from `0` to `365`. `0` is treated as unlimited and
     * stored as `null` in the response.
     *
     * Ignored and forced to `1` when `orderLevelDiscount` is `true`.
     *
     * @var ?int $discountPeriodCount
     */
    #[JsonProperty('discountPeriodCount')]
    public ?int $discountPeriodCount;

    /**
     * Applies the discount starting in the first billing period rather
     * than the next renewal period. Requires a feature flag on your
     * account.
     *
     * Ignored and forced to `true` when `orderLevelDiscount` is `true`.
     *
     * @var ?bool $applyDiscountImmediately
     */
    #[JsonProperty('applyDiscountImmediately')]
    public ?bool $applyDiscountImmediately;

    /**
     * @var ?bool $combine Allows this discount to stack with other active discounts. Forced to `true` when `orderLevelDiscount` is `true`.
     */
    #[JsonProperty('combine')]
    public ?bool $combine;

    /**
     * Automatically selects the most favorable discount for the
     * customer when multiple discounts are applicable. Only applies
     * when `combine` is `false`. Requires a feature flag on your
     * account.
     *
     * **Note:** This field is accepted without error but has no effect
     * until the feature flag is enabled. It is not returned in GET
     * responses.
     *
     * @var ?bool $autoSelectDiscount
     */
    #[JsonProperty('autoSelectDiscount')]
    public ?bool $autoSelectDiscount;

    /**
     * Localized description of the discount, visible to customers at
     * checkout. Provide each translation as a key-value pair using the
     * ISO 639-1 language code as the key (e.g. `en`, `de`, `fr`).
     *
     * @var ?CouponRequestReason $reason
     */
    #[JsonProperty('reason')]
    public ?CouponRequestReason $reason;

    /**
     * Maximum number of times this discount can be applied across all
     * customers and codes. `0` means unlimited.
     *
     * **Note:** This value is returned as a string in GET responses.
     * `0` sent → `""` received. Both represent unlimited.
     *
     * @var ?int $limit
     */
    #[JsonProperty('limit')]
    public ?int $limit;

    /**
     * @var ?Availability $available
     */
    #[JsonProperty('available')]
    public ?Availability $available;

    /**
     * Coupon codes that activate this discount at checkout.
     *
     * **Code handling**
     *
     * - **Case:** Codes are normalized to uppercase on storage.
     *   `summer10` and `SUMMER10` are stored as the same code.
     * - **Duplicates:** Duplicate codes within this array are
     *   accepted without error and echoed verbatim in the response,
     *   but storage silently dedupes (case-insensitively) to a
     *   single entry per unique code. Call
     *   `GET /coupons/{coupon_id}/codes` after the write to
     *   confirm the stored state.
     * - **Format:** Alphanumeric characters, hyphens, and
     *   underscores only. Spaces and other special characters are
     *   rejected.
     *
     * @var ?array<string> $codes
     */
    #[JsonProperty('codes'), ArrayType(['string'])]
    public ?array $codes;

    /**
     * @var ?array<string> $products Product path identifiers this discount applies to. An empty array applies the discount to all eligible products.
     */
    #[JsonProperty('products'), ArrayType(['string'])]
    public ?array $products;

    /**
     * @param array{
     *   coupon: string,
     *   orderLevelDiscount?: ?bool,
     *   hasMultiDiscount?: ?bool,
     *   discount?: ?DiscountConfig,
     *   discounts?: ?array<MultiDiscountTier>,
     *   discountPeriodCount?: ?int,
     *   applyDiscountImmediately?: ?bool,
     *   combine?: ?bool,
     *   autoSelectDiscount?: ?bool,
     *   reason?: ?CouponRequestReason,
     *   limit?: ?int,
     *   available?: ?Availability,
     *   codes?: ?array<string>,
     *   products?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->coupon = $values['coupon'];
        $this->orderLevelDiscount = $values['orderLevelDiscount'] ?? null;
        $this->hasMultiDiscount = $values['hasMultiDiscount'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->discounts = $values['discounts'] ?? null;
        $this->discountPeriodCount = $values['discountPeriodCount'] ?? null;
        $this->applyDiscountImmediately = $values['applyDiscountImmediately'] ?? null;
        $this->combine = $values['combine'] ?? null;
        $this->autoSelectDiscount = $values['autoSelectDiscount'] ?? null;
        $this->reason = $values['reason'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->available = $values['available'] ?? null;
        $this->codes = $values['codes'] ?? null;
        $this->products = $values['products'] ?? null;
    }
}
