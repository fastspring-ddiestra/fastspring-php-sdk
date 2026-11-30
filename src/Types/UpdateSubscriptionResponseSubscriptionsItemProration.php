<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;

/**
 * Details of proration calculations, if applicable.
 */
class UpdateSubscriptionResponseSubscriptionsItemProration extends JsonSerializableType
{
    /**
     * @var ?string $productPath The product path for the subscription item.
     */
    #[JsonProperty('productPath')]
    public ?string $productPath;

    /**
     * @var ?string $currency The currency used for the proration calculations.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?DateTime $nextPeriodStartDate The start date of the next billing period.
     */
    #[JsonProperty('nextPeriodStartDate'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $nextPeriodStartDate;

    /**
     * @var ?DateTime $nextPeriodEndDate The end date of the next billing period.
     */
    #[JsonProperty('nextPeriodEndDate'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $nextPeriodEndDate;

    /**
     * @var ?float $previousRemainingDays The remaining days in the previous billing period before the change.
     */
    #[JsonProperty('previousRemainingDays')]
    public ?float $previousRemainingDays;

    /**
     * @var ?float $periodPastDays The days elapsed in the current billing period.
     */
    #[JsonProperty('periodPastDays')]
    public ?float $periodPastDays;

    /**
     * @var ?float $nextRemainingDays The remaining days in the new billing period after the change.
     */
    #[JsonProperty('nextRemainingDays')]
    public ?float $nextRemainingDays;

    /**
     * @var ?UpdateSubscriptionResponseSubscriptionsItemProrationRegularPeriod $regularPeriod Details about the regular billing period.
     */
    #[JsonProperty('regularPeriod')]
    public ?UpdateSubscriptionResponseSubscriptionsItemProrationRegularPeriod $regularPeriod;

    /**
     * @var ?UpdateSubscriptionResponseSubscriptionsItemProrationNextPricePerPeriod $nextPricePerPeriod Pricing details for the next billing period.
     */
    #[JsonProperty('nextPricePerPeriod')]
    public ?UpdateSubscriptionResponseSubscriptionsItemProrationNextPricePerPeriod $nextPricePerPeriod;

    /**
     * @var ?UpdateSubscriptionResponseSubscriptionsItemProrationPreviousPricePerPeriod $previousPricePerPeriod Pricing details for the previous billing period.
     */
    #[JsonProperty('previousPricePerPeriod')]
    public ?UpdateSubscriptionResponseSubscriptionsItemProrationPreviousPricePerPeriod $previousPricePerPeriod;

    /**
     * @var ?float $utilizedAmount The prorated amount for the used portion of the subscription.
     */
    #[JsonProperty('utilizedAmount')]
    public ?float $utilizedAmount;

    /**
     * @var ?float $creditAmount The credit amount applied for unused portions.
     */
    #[JsonProperty('creditAmount')]
    public ?float $creditAmount;

    /**
     * @var ?float $proratedAmount The prorated price for the new item.
     */
    #[JsonProperty('proratedAmount')]
    public ?float $proratedAmount;

    /**
     * @var ?float $chargeAmount The charge applied after proration.
     */
    #[JsonProperty('chargeAmount')]
    public ?float $chargeAmount;

    /**
     * @var ?float $prorateAdjustment The prorated price for the unused portion of the subscription.
     */
    #[JsonProperty('prorateAdjustment')]
    public ?float $prorateAdjustment;

    /**
     * @var ?float $refundAmount The refunded amount for unused portions.
     */
    #[JsonProperty('refundAmount')]
    public ?float $refundAmount;

    /**
     * @param array{
     *   productPath?: ?string,
     *   currency?: ?string,
     *   nextPeriodStartDate?: ?DateTime,
     *   nextPeriodEndDate?: ?DateTime,
     *   previousRemainingDays?: ?float,
     *   periodPastDays?: ?float,
     *   nextRemainingDays?: ?float,
     *   regularPeriod?: ?UpdateSubscriptionResponseSubscriptionsItemProrationRegularPeriod,
     *   nextPricePerPeriod?: ?UpdateSubscriptionResponseSubscriptionsItemProrationNextPricePerPeriod,
     *   previousPricePerPeriod?: ?UpdateSubscriptionResponseSubscriptionsItemProrationPreviousPricePerPeriod,
     *   utilizedAmount?: ?float,
     *   creditAmount?: ?float,
     *   proratedAmount?: ?float,
     *   chargeAmount?: ?float,
     *   prorateAdjustment?: ?float,
     *   refundAmount?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->productPath = $values['productPath'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->nextPeriodStartDate = $values['nextPeriodStartDate'] ?? null;
        $this->nextPeriodEndDate = $values['nextPeriodEndDate'] ?? null;
        $this->previousRemainingDays = $values['previousRemainingDays'] ?? null;
        $this->periodPastDays = $values['periodPastDays'] ?? null;
        $this->nextRemainingDays = $values['nextRemainingDays'] ?? null;
        $this->regularPeriod = $values['regularPeriod'] ?? null;
        $this->nextPricePerPeriod = $values['nextPricePerPeriod'] ?? null;
        $this->previousPricePerPeriod = $values['previousPricePerPeriod'] ?? null;
        $this->utilizedAmount = $values['utilizedAmount'] ?? null;
        $this->creditAmount = $values['creditAmount'] ?? null;
        $this->proratedAmount = $values['proratedAmount'] ?? null;
        $this->chargeAmount = $values['chargeAmount'] ?? null;
        $this->prorateAdjustment = $values['prorateAdjustment'] ?? null;
        $this->refundAmount = $values['refundAmount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
