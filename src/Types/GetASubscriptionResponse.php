<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Response schema containing detailed subscription information.
 */
class GetASubscriptionResponse extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the subscription.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $subscription Identifier for the subscription, same as `id`.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?bool $active Indicates if the subscription is active.
     */
    #[JsonProperty('active')]
    public ?bool $active;

    /**
     * @var ?string $state Current state of the subscription (e.g., trial, active, canceled).
     */
    #[JsonProperty('state')]
    public ?string $state;

    /**
     * @var ?bool $isSubscriptionEligibleForPauseByBuyer Indicates if the buyer can pause the subscription.
     */
    #[JsonProperty('isSubscriptionEligibleForPauseByBuyer')]
    public ?bool $isSubscriptionEligibleForPauseByBuyer;

    /**
     * @var ?bool $isPauseScheduled Indicates if a pause is scheduled for the subscription.
     */
    #[JsonProperty('isPauseScheduled')]
    public ?bool $isPauseScheduled;

    /**
     * @var ?int $changed Timestamp of the last change to the subscription in milliseconds.
     */
    #[JsonProperty('changed')]
    public ?int $changed;

    /**
     * @var ?int $changedValue Value of the last change timestamp in milliseconds.
     */
    #[JsonProperty('changedValue')]
    public ?int $changedValue;

    /**
     * @var ?int $changedInSeconds Value of the last change timestamp in seconds.
     */
    #[JsonProperty('changedInSeconds')]
    public ?int $changedInSeconds;

    /**
     * @var ?string $changedDisplay Human-readable display of the last change date.
     */
    #[JsonProperty('changedDisplay')]
    public ?string $changedDisplay;

    /**
     * @var ?bool $live Indicates if the subscription is live or in test mode.
     */
    #[JsonProperty('live')]
    public ?bool $live;

    /**
     * @var ?string $declineReason Reason for payment decline, if applicable.
     */
    #[JsonProperty('declineReason')]
    public ?string $declineReason;

    /**
     * @var ?string $paymentMethod The payment method associated with the subscription.
     */
    #[JsonProperty('paymentMethod')]
    public ?string $paymentMethod;

    /**
     * @var ?string $expiry Expiry date of the payment method in MM/YY format.
     */
    #[JsonProperty('expiry')]
    public ?string $expiry;

    /**
     * @var ?string $cardEnding Last four digits of the payment card.
     */
    #[JsonProperty('cardEnding')]
    public ?string $cardEnding;

    /**
     * @var ?string $cardType Type of payment card used (e.g., VISA, Mastercard).
     */
    #[JsonProperty('cardType')]
    public ?string $cardType;

    /**
     * @var ?string $currency Currency used for subscription billing.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $account Account ID associated with the subscription.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?string $product Product path of the subscription.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $sku SKU of the subscription product.
     */
    #[JsonProperty('sku')]
    public ?string $sku;

    /**
     * @var ?string $display Display name of the subscription product.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?int $quantity Quantity of the subscription product.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?bool $adhoc Indicates if the subscription is ad-hoc.
     */
    #[JsonProperty('adhoc')]
    public ?bool $adhoc;

    /**
     * @var ?bool $autoRenew Indicates if the subscription is set to auto-renew.
     */
    #[JsonProperty('autoRenew')]
    public ?bool $autoRenew;

    /**
     * @var ?float $price Price of the subscription.
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @var ?string $priceDisplay Human-readable display of the subscription price.
     */
    #[JsonProperty('priceDisplay')]
    public ?string $priceDisplay;

    /**
     * @var ?float $priceInPayoutCurrency Subscription price in the payout currency.
     */
    #[JsonProperty('priceInPayoutCurrency')]
    public ?float $priceInPayoutCurrency;

    /**
     * @var ?string $priceInPayoutCurrencyDisplay Human-readable display of the subscription price in payout currency.
     */
    #[JsonProperty('priceInPayoutCurrencyDisplay')]
    public ?string $priceInPayoutCurrencyDisplay;

    /**
     * @var ?float $discount Discount amount applied to the subscription.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?string $discountDisplay Human-readable display of the discount amount.
     */
    #[JsonProperty('discountDisplay')]
    public ?string $discountDisplay;

    /**
     * @var ?float $discountInPayoutCurrency Discount amount in the payout currency.
     */
    #[JsonProperty('discountInPayoutCurrency')]
    public ?float $discountInPayoutCurrency;

    /**
     * @var ?string $discountInPayoutCurrencyDisplay Human-readable display of the discount in payout currency.
     */
    #[JsonProperty('discountInPayoutCurrencyDisplay')]
    public ?string $discountInPayoutCurrencyDisplay;

    /**
     * @var ?float $subtotal Subtotal amount of the subscription.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Human-readable display of the subscription subtotal.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $subtotalInPayoutCurrency Subtotal amount in the payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrency')]
    public ?float $subtotalInPayoutCurrency;

    /**
     * @var ?string $subtotalInPayoutCurrencyDisplay Human-readable display of the subtotal in payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrencyDisplay')]
    public ?string $subtotalInPayoutCurrencyDisplay;

    /**
     * @var ?array<string, string> $attributes Custom attributes associated with the subscription.
     */
    #[JsonProperty('attributes'), ArrayType(['string' => 'string'])]
    public ?array $attributes;

    /**
     * @var ?array<GetASubscriptionResponseAddonsItem> $addons Add-ons associated with the subscription.
     */
    #[JsonProperty('addons'), ArrayType([GetASubscriptionResponseAddonsItem::class])]
    public ?array $addons;

    /**
     * @var ?int $nextChargeDate The next charge date for the subscription (epoch time in milliseconds), or `null` when no further charge is scheduled.
     */
    #[JsonProperty('nextChargeDate')]
    public ?int $nextChargeDate;

    /**
     * @param array{
     *   id?: ?string,
     *   subscription?: ?string,
     *   active?: ?bool,
     *   state?: ?string,
     *   isSubscriptionEligibleForPauseByBuyer?: ?bool,
     *   isPauseScheduled?: ?bool,
     *   changed?: ?int,
     *   changedValue?: ?int,
     *   changedInSeconds?: ?int,
     *   changedDisplay?: ?string,
     *   live?: ?bool,
     *   declineReason?: ?string,
     *   paymentMethod?: ?string,
     *   expiry?: ?string,
     *   cardEnding?: ?string,
     *   cardType?: ?string,
     *   currency?: ?string,
     *   account?: ?string,
     *   product?: ?string,
     *   sku?: ?string,
     *   display?: ?string,
     *   quantity?: ?int,
     *   adhoc?: ?bool,
     *   autoRenew?: ?bool,
     *   price?: ?float,
     *   priceDisplay?: ?string,
     *   priceInPayoutCurrency?: ?float,
     *   priceInPayoutCurrencyDisplay?: ?string,
     *   discount?: ?float,
     *   discountDisplay?: ?string,
     *   discountInPayoutCurrency?: ?float,
     *   discountInPayoutCurrencyDisplay?: ?string,
     *   subtotal?: ?float,
     *   subtotalDisplay?: ?string,
     *   subtotalInPayoutCurrency?: ?float,
     *   subtotalInPayoutCurrencyDisplay?: ?string,
     *   attributes?: ?array<string, string>,
     *   addons?: ?array<GetASubscriptionResponseAddonsItem>,
     *   nextChargeDate?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
        $this->active = $values['active'] ?? null;
        $this->state = $values['state'] ?? null;
        $this->isSubscriptionEligibleForPauseByBuyer = $values['isSubscriptionEligibleForPauseByBuyer'] ?? null;
        $this->isPauseScheduled = $values['isPauseScheduled'] ?? null;
        $this->changed = $values['changed'] ?? null;
        $this->changedValue = $values['changedValue'] ?? null;
        $this->changedInSeconds = $values['changedInSeconds'] ?? null;
        $this->changedDisplay = $values['changedDisplay'] ?? null;
        $this->live = $values['live'] ?? null;
        $this->declineReason = $values['declineReason'] ?? null;
        $this->paymentMethod = $values['paymentMethod'] ?? null;
        $this->expiry = $values['expiry'] ?? null;
        $this->cardEnding = $values['cardEnding'] ?? null;
        $this->cardType = $values['cardType'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->product = $values['product'] ?? null;
        $this->sku = $values['sku'] ?? null;
        $this->display = $values['display'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->adhoc = $values['adhoc'] ?? null;
        $this->autoRenew = $values['autoRenew'] ?? null;
        $this->price = $values['price'] ?? null;
        $this->priceDisplay = $values['priceDisplay'] ?? null;
        $this->priceInPayoutCurrency = $values['priceInPayoutCurrency'] ?? null;
        $this->priceInPayoutCurrencyDisplay = $values['priceInPayoutCurrencyDisplay'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->discountDisplay = $values['discountDisplay'] ?? null;
        $this->discountInPayoutCurrency = $values['discountInPayoutCurrency'] ?? null;
        $this->discountInPayoutCurrencyDisplay = $values['discountInPayoutCurrencyDisplay'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->subtotalDisplay = $values['subtotalDisplay'] ?? null;
        $this->subtotalInPayoutCurrency = $values['subtotalInPayoutCurrency'] ?? null;
        $this->subtotalInPayoutCurrencyDisplay = $values['subtotalInPayoutCurrencyDisplay'] ?? null;
        $this->attributes = $values['attributes'] ?? null;
        $this->addons = $values['addons'] ?? null;
        $this->nextChargeDate = $values['nextChargeDate'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
