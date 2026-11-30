<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;
use DFS\Core\Types\ArrayType;

class UpdateSubscriptionsRequestSubscriptionsItem extends JsonSerializableType
{
    /**
     * @var string $subscription Unique identifier for the subscription.
     */
    #[JsonProperty('subscription')]
    public string $subscription;

    /**
     * @var ?string $product Catalog product path of the new subscription product.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?int $quantity Quantity of the product or add-on.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?DateTime $next The next charge date for the subscription (UTC format or epoch time in milliseconds).
     */
    #[JsonProperty('next'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $next;

    /**
     * @var ?DateTime $end The end date for the subscription (YYYY-MM-DD format) or 0 for indefinite renewal.
     */
    #[JsonProperty('end'), Date(Date::TYPE_DATE)]
    public ?DateTime $end;

    /**
     * @var ?bool $isEndDateSet Indicates whether the end date is explicitly set.
     */
    #[JsonProperty('isEndDateSet')]
    public ?bool $isEndDateSet;

    /**
     * @var ?array<string> $coupons Array of coupon codes applied to the subscription. Pass an empty array to remove coupons.
     */
    #[JsonProperty('coupons'), ArrayType(['string'])]
    public ?array $coupons;

    /**
     * @var ?array<UpdateSubscriptionsRequestSubscriptionsItemAddonsItem> $addons List of add-on products to add, update, or remove for the subscription.
     */
    #[JsonProperty('addons'), ArrayType([UpdateSubscriptionsRequestSubscriptionsItemAddonsItem::class])]
    public ?array $addons;

    /**
     * @var ?UpdateSubscriptionsRequestSubscriptionsItemPricing $pricing Pricing and discount details for the subscription.
     */
    #[JsonProperty('pricing')]
    public ?UpdateSubscriptionsRequestSubscriptionsItemPricing $pricing;

    /**
     * @var ?bool $manualRenew If true, changes the subscription to manual renewal.
     */
    #[JsonProperty('manualRenew')]
    public ?bool $manualRenew;

    /**
     * @var ?string $taxExemptId Tax exemption ID to add or update for the subscription.
     */
    #[JsonProperty('taxExemptId')]
    public ?string $taxExemptId;

    /**
     * @var ?string $deactivation Set to null to resume a canceled subscription.
     */
    #[JsonProperty('deactivation')]
    public ?string $deactivation;

    /**
     * If true, calculates prorated charges or credits based on changes made. Any refunds are applied as a credit to the remaining period.
     *
     * The `prorate` parameter is not supported when updating the next charge date.
     *
     * @var ?bool $prorate
     */
    #[JsonProperty('prorate')]
    public ?bool $prorate;

    /**
     * @var ?bool $preview If true, returns a preview of prorated charges and credits without committing the changes.
     */
    #[JsonProperty('preview')]
    public ?bool $preview;

    /**
     * @var ?int $remainingPeriods Number of remaining billing periods for the subscription. Set to null for indefinite renewal.
     */
    #[JsonProperty('remainingPeriods')]
    public ?int $remainingPeriods;

    /**
     * @param array{
     *   subscription: string,
     *   product?: ?string,
     *   quantity?: ?int,
     *   next?: ?DateTime,
     *   end?: ?DateTime,
     *   isEndDateSet?: ?bool,
     *   coupons?: ?array<string>,
     *   addons?: ?array<UpdateSubscriptionsRequestSubscriptionsItemAddonsItem>,
     *   pricing?: ?UpdateSubscriptionsRequestSubscriptionsItemPricing,
     *   manualRenew?: ?bool,
     *   taxExemptId?: ?string,
     *   deactivation?: ?string,
     *   prorate?: ?bool,
     *   preview?: ?bool,
     *   remainingPeriods?: ?int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->subscription = $values['subscription'];
        $this->product = $values['product'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->next = $values['next'] ?? null;
        $this->end = $values['end'] ?? null;
        $this->isEndDateSet = $values['isEndDateSet'] ?? null;
        $this->coupons = $values['coupons'] ?? null;
        $this->addons = $values['addons'] ?? null;
        $this->pricing = $values['pricing'] ?? null;
        $this->manualRenew = $values['manualRenew'] ?? null;
        $this->taxExemptId = $values['taxExemptId'] ?? null;
        $this->deactivation = $values['deactivation'] ?? null;
        $this->prorate = $values['prorate'] ?? null;
        $this->preview = $values['preview'] ?? null;
        $this->remainingPeriods = $values['remainingPeriods'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
