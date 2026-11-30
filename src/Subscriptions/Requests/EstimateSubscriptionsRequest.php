<?php

namespace DFS\Subscriptions\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Subscriptions\Types\EstimateSubscriptionsRequestPricing;
use DFS\Subscriptions\Types\EstimateSubscriptionsRequestAddonsItem;
use DFS\Core\Types\ArrayType;

class EstimateSubscriptionsRequest extends JsonSerializableType
{
    /**
     * @var string $subscription Unique identifier for the subscription.
     */
    #[JsonProperty('subscription')]
    public string $subscription;

    /**
     * @var ?string $product Product identifier for the subscription change.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?int $quantity Quantity of the product.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?EstimateSubscriptionsRequestPricing $pricing Pricing details for the subscription.
     */
    #[JsonProperty('pricing')]
    public ?EstimateSubscriptionsRequestPricing $pricing;

    /**
     * @var ?array<EstimateSubscriptionsRequestAddonsItem> $addons List of add-ons included in the subscription.
     */
    #[JsonProperty('addons'), ArrayType([EstimateSubscriptionsRequestAddonsItem::class])]
    public ?array $addons;

    /**
     * @var ?bool $prorate Indicates whether the subscription change should be prorated.
     */
    #[JsonProperty('prorate')]
    public ?bool $prorate;

    /**
     * @var ?array<string> $coupons Array of coupon codes to be applied to the subscription.
     */
    #[JsonProperty('coupons'), ArrayType(['string'])]
    public ?array $coupons;

    /**
     * @param array{
     *   subscription: string,
     *   product?: ?string,
     *   quantity?: ?int,
     *   pricing?: ?EstimateSubscriptionsRequestPricing,
     *   addons?: ?array<EstimateSubscriptionsRequestAddonsItem>,
     *   prorate?: ?bool,
     *   coupons?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->subscription = $values['subscription'];
        $this->product = $values['product'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->pricing = $values['pricing'] ?? null;
        $this->addons = $values['addons'] ?? null;
        $this->prorate = $values['prorate'] ?? null;
        $this->coupons = $values['coupons'] ?? null;
    }
}
