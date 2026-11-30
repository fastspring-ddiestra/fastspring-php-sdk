<?php

namespace DFS\Products\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DFS\Core\Types\Union;

/**
 * Pricing details for the product.
 */
class CreateoneormorenewproductsRequestProductsItemPricing extends JsonSerializableType
{
    /**
     * @var CreateoneormorenewproductsRequestProductsItemPricingPrice $price The price for the product in different currencies.
     */
    #[JsonProperty('price')]
    public CreateoneormorenewproductsRequestProductsItemPricingPrice $price;

    /**
     * @var ?int $trial The trial period for the product, in days. Only needed if you are creating a subscription.
     */
    #[JsonProperty('trial')]
    public ?int $trial;

    /**
     * @var ?value-of<CreateoneormorenewproductsRequestProductsItemPricingInterval> $interval The billing interval for the product.
     */
    #[JsonProperty('interval')]
    public ?string $interval;

    /**
     * @var ?int $intervalLength Length of the billing interval.
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @var ?value-of<CreateoneormorenewproductsRequestProductsItemPricingQuantityBehavior> $quantityBehavior Defines the behavior for the quantity of the product, such as whether it's allowed to be purchased in different quantities.
     */
    #[JsonProperty('quantityBehavior')]
    public ?string $quantityBehavior;

    /**
     * @var ?int $quantityDefault The default quantity for the product, such as 1 if no other quantity is specified.
     */
    #[JsonProperty('quantityDefault')]
    public ?int $quantityDefault;

    /**
     * @var ?bool $paymentCollected Whether the payment for the product is collected upfront. This field is optional and defaults to `true` if not specified.
     */
    #[JsonProperty('paymentCollected')]
    public ?bool $paymentCollected;

    /**
     * @var ?bool $paidTrial Whether the trial is paid. This field is optional and defaults to `false` if not specified.
     */
    #[JsonProperty('paidTrial')]
    public ?bool $paidTrial;

    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemPricingTrialPrice $trialPrice The price for the trial period in different currencies. This is mandatory if `paidTrial` is true.
     */
    #[JsonProperty('trialPrice')]
    public ?CreateoneormorenewproductsRequestProductsItemPricingTrialPrice $trialPrice;

    /**
     * Defines the discount applied when a minimum order quantity is reached, either as a percentage off or a fixed amount off.
     *
     * | Input Format                                 | Description                                                                                                                                | Example                             |
     * |----------------------------------------------|--------------------------------------------------------------------------------------------------------------------------------------------|-------------------------------------|
     * | `<quantity>: <discount>`                     | Percentage discount. If `<quantity>` units are purchased, a `<discount>`% discount is applied.                                             | `10: 25`                            |
     * | `<quantity>: {<currency>: <amount>, ...}`    | Fixed amount discount. If `<quantity>` units are purchased, the discount is a fixed `<amount>` off in the specified currency.               | `10: {USD: 25.00, EUR: 15}`          |
     *
     * **Note:** Mixed discount types (combining percentage and fixed amounts for the same quantity) are not supported.
     *
     * @var ?array<string, (
     *    float
     *   |array<string, float>
     * )> $quantityDiscounts
     */
    #[JsonProperty('quantityDiscounts'), ArrayType(['string' => new Union('float', ['string' => 'float'])])]
    public ?array $quantityDiscounts;

    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemPricingDiscountReason $discountReason Reason for the discount in various languages.
     */
    #[JsonProperty('discountReason')]
    public ?CreateoneormorenewproductsRequestProductsItemPricingDiscountReason $discountReason;

    /**
     * @var ?int $discountDuration Duration (in billing intervals) for which the discount applies.
     */
    #[JsonProperty('discountDuration')]
    public ?int $discountDuration;

    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemPricingReminderNotification $reminderNotification Reminder notification settings.
     */
    #[JsonProperty('reminderNotification')]
    public ?CreateoneormorenewproductsRequestProductsItemPricingReminderNotification $reminderNotification;

    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemPricingOverdueNotification $overdueNotification Overdue notification settings.
     */
    #[JsonProperty('overdueNotification')]
    public ?CreateoneormorenewproductsRequestProductsItemPricingOverdueNotification $overdueNotification;

    /**
     * @var ?CreateoneormorenewproductsRequestProductsItemPricingCancellation $cancellation Cancellation details for the product pricing.
     */
    #[JsonProperty('cancellation')]
    public ?CreateoneormorenewproductsRequestProductsItemPricingCancellation $cancellation;

    /**
     * @param array{
     *   price: CreateoneormorenewproductsRequestProductsItemPricingPrice,
     *   trial?: ?int,
     *   interval?: ?value-of<CreateoneormorenewproductsRequestProductsItemPricingInterval>,
     *   intervalLength?: ?int,
     *   quantityBehavior?: ?value-of<CreateoneormorenewproductsRequestProductsItemPricingQuantityBehavior>,
     *   quantityDefault?: ?int,
     *   paymentCollected?: ?bool,
     *   paidTrial?: ?bool,
     *   trialPrice?: ?CreateoneormorenewproductsRequestProductsItemPricingTrialPrice,
     *   quantityDiscounts?: ?array<string, (
     *    float
     *   |array<string, float>
     * )>,
     *   discountReason?: ?CreateoneormorenewproductsRequestProductsItemPricingDiscountReason,
     *   discountDuration?: ?int,
     *   reminderNotification?: ?CreateoneormorenewproductsRequestProductsItemPricingReminderNotification,
     *   overdueNotification?: ?CreateoneormorenewproductsRequestProductsItemPricingOverdueNotification,
     *   cancellation?: ?CreateoneormorenewproductsRequestProductsItemPricingCancellation,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->price = $values['price'];
        $this->trial = $values['trial'] ?? null;
        $this->interval = $values['interval'] ?? null;
        $this->intervalLength = $values['intervalLength'] ?? null;
        $this->quantityBehavior = $values['quantityBehavior'] ?? null;
        $this->quantityDefault = $values['quantityDefault'] ?? null;
        $this->paymentCollected = $values['paymentCollected'] ?? null;
        $this->paidTrial = $values['paidTrial'] ?? null;
        $this->trialPrice = $values['trialPrice'] ?? null;
        $this->quantityDiscounts = $values['quantityDiscounts'] ?? null;
        $this->discountReason = $values['discountReason'] ?? null;
        $this->discountDuration = $values['discountDuration'] ?? null;
        $this->reminderNotification = $values['reminderNotification'] ?? null;
        $this->overdueNotification = $values['overdueNotification'] ?? null;
        $this->cancellation = $values['cancellation'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
