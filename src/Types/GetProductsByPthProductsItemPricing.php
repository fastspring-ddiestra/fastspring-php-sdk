<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DFS\Core\Types\Union;

/**
 * Pricing details for the product.
 */
class GetProductsByPthProductsItemPricing extends JsonSerializableType
{
    /**
     * @var ?int $trial The trial period for the product, in days. Only needed if you are creating a subscription.
     */
    #[JsonProperty('trial')]
    public ?int $trial;

    /**
     * @var ?value-of<GetProductsByPthProductsItemPricingInterval> $interval The billing interval for the product.
     */
    #[JsonProperty('interval')]
    public ?string $interval;

    /**
     * @var ?int $intervalLength Length of the billing interval.
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @var ?int $intervalCount The number of subscription rebill periods.
     */
    #[JsonProperty('intervalCount')]
    public ?int $intervalCount;

    /**
     * @var ?value-of<GetProductsByPthProductsItemPricingQuantityBehavior> $quantityBehavior Defines the behavior for the quantity of the product, such as whether it's allowed to be purchased in different quantities.
     */
    #[JsonProperty('quantityBehavior')]
    public ?string $quantityBehavior;

    /**
     * @var ?int $quantityDefault The default quantity of the product, such as 1 if no other quantity is specified.
     */
    #[JsonProperty('quantityDefault')]
    public ?int $quantityDefault;

    /**
     * @var ?GetProductsByPthProductsItemPricingPrice $price The price for the product in different currencies.
     */
    #[JsonProperty('price')]
    public ?GetProductsByPthProductsItemPricingPrice $price;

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
     * @var ?bool $dateLimitsEnabled Whether date limits for the product pricing are enabled.
     */
    #[JsonProperty('dateLimitsEnabled')]
    public ?bool $dateLimitsEnabled;

    /**
     * @var ?GetProductsByPthProductsItemPricingSetupFee $setupFee One-time setup fee details.
     */
    #[JsonProperty('setupFee')]
    public ?GetProductsByPthProductsItemPricingSetupFee $setupFee;

    /**
     * @var ?GetProductsByPthProductsItemPricingReminderNotification $reminderNotification Reminder notification settings.
     */
    #[JsonProperty('reminderNotification')]
    public ?GetProductsByPthProductsItemPricingReminderNotification $reminderNotification;

    /**
     * @var ?GetProductsByPthProductsItemPricingOverdueNotification $overdueNotification Overdue notification settings.
     */
    #[JsonProperty('overdueNotification')]
    public ?GetProductsByPthProductsItemPricingOverdueNotification $overdueNotification;

    /**
     * @var ?GetProductsByPthProductsItemPricingCancellation $cancellation Cancellation details for the product pricing.
     */
    #[JsonProperty('cancellation')]
    public ?GetProductsByPthProductsItemPricingCancellation $cancellation;

    /**
     * @param array{
     *   trial?: ?int,
     *   interval?: ?value-of<GetProductsByPthProductsItemPricingInterval>,
     *   intervalLength?: ?int,
     *   intervalCount?: ?int,
     *   quantityBehavior?: ?value-of<GetProductsByPthProductsItemPricingQuantityBehavior>,
     *   quantityDefault?: ?int,
     *   price?: ?GetProductsByPthProductsItemPricingPrice,
     *   quantityDiscounts?: ?array<string, (
     *    float
     *   |array<string, float>
     * )>,
     *   dateLimitsEnabled?: ?bool,
     *   setupFee?: ?GetProductsByPthProductsItemPricingSetupFee,
     *   reminderNotification?: ?GetProductsByPthProductsItemPricingReminderNotification,
     *   overdueNotification?: ?GetProductsByPthProductsItemPricingOverdueNotification,
     *   cancellation?: ?GetProductsByPthProductsItemPricingCancellation,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->trial = $values['trial'] ?? null;
        $this->interval = $values['interval'] ?? null;
        $this->intervalLength = $values['intervalLength'] ?? null;
        $this->intervalCount = $values['intervalCount'] ?? null;
        $this->quantityBehavior = $values['quantityBehavior'] ?? null;
        $this->quantityDefault = $values['quantityDefault'] ?? null;
        $this->price = $values['price'] ?? null;
        $this->quantityDiscounts = $values['quantityDiscounts'] ?? null;
        $this->dateLimitsEnabled = $values['dateLimitsEnabled'] ?? null;
        $this->setupFee = $values['setupFee'] ?? null;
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
