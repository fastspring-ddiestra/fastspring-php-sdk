<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;

class PostSubscriptionSyncResponseReportItem extends JsonSerializableType
{
    /**
     * @var ?float $arr Cumulative Annual Run Rate until the endDate selected.
     */
    #[JsonProperty('arr')]
    public ?float $arr;

    /**
     * @var ?float $subscriptions Cumulative number of subscriptions until the endDate selected.
     */
    #[JsonProperty('subscriptions')]
    public ?float $subscriptions;

    /**
     * @var ?float $subscriberLoss Subscribers lost in the selected period of time.
     */
    #[JsonProperty('subscriber_loss')]
    public ?float $subscriberLoss;

    /**
     * @var ?float $customerChurn Sum of subscriber loss over the prior 30 days divided by the active customers 30 days ago.
     */
    #[JsonProperty('customer_churn')]
    public ?float $customerChurn;

    /**
     * @var ?float $subscribers Cumulative number of subscribers until the endDate selected.
     */
    #[JsonProperty('subscribers')]
    public ?float $subscribers;

    /**
     * @var ?float $mrrGrowthRate (MRR for the current day - MRR 30 days ago)/ MRR 30 days ago.
     */
    #[JsonProperty('mrr_growth_rate')]
    public ?float $mrrGrowthRate;

    /**
     * @var ?float $newSubscribers New subscribers in the selected period of time.
     */
    #[JsonProperty('new_subscribers')]
    public ?float $newSubscribers;

    /**
     * @var ?float $averageMrr Cumulative Average Monthly Recurring Revenue until the endDate selected.
     */
    #[JsonProperty('average_mrr')]
    public ?float $averageMrr;

    /**
     * @var ?float $mrr Cumulative Monthly Recurring Revenue until the endDate selected.
     */
    #[JsonProperty('mrr')]
    public ?float $mrr;

    /**
     * @var ?string $productName The product name.
     */
    #[JsonProperty('product_name')]
    public ?string $productName;

    /**
     * @var ?DateTime $occurredDate Date of the subscription.
     */
    #[JsonProperty('occurred_date'), Date(Date::TYPE_DATE)]
    public ?DateTime $occurredDate;

    /**
     * @var ?int $cancellations Number of cancellations in the selected period of time.
     */
    #[JsonProperty('cancellations')]
    public ?int $cancellations;

    /**
     * @var ?float $revenueChurn Sum of MRR decrease over the prior 30 days divided by the MRR 30 days ago.
     */
    #[JsonProperty('revenue_churn')]
    public ?float $revenueChurn;

    /**
     * @var ?float $lifetimeValue The AVG MRR divided by the customer churn (percentage).
     */
    #[JsonProperty('lifetime_value')]
    public ?float $lifetimeValue;

    /**
     * @var ?float $mrrDecrease MRR decrease in the selected period.
     */
    #[JsonProperty('mrr_decrease')]
    public ?float $mrrDecrease;

    /**
     * @var ?float $mrrIncrease MRR increase in the selected period.
     */
    #[JsonProperty('mrr_increase')]
    public ?float $mrrIncrease;

    /**
     * @var ?string $siteId An identifier for the store or site associated with the quote/report.
     */
    #[JsonProperty('site_id')]
    public ?string $siteId;

    /**
     * @var ?string $countryName The country name.
     */
    #[JsonProperty('country_name')]
    public ?string $countryName;

    /**
     * @var ?float $activations Number of activations in the selected period of time.
     */
    #[JsonProperty('activations')]
    public ?float $activations;

    /**
     * @param array{
     *   arr?: ?float,
     *   subscriptions?: ?float,
     *   subscriberLoss?: ?float,
     *   customerChurn?: ?float,
     *   subscribers?: ?float,
     *   mrrGrowthRate?: ?float,
     *   newSubscribers?: ?float,
     *   averageMrr?: ?float,
     *   mrr?: ?float,
     *   productName?: ?string,
     *   occurredDate?: ?DateTime,
     *   cancellations?: ?int,
     *   revenueChurn?: ?float,
     *   lifetimeValue?: ?float,
     *   mrrDecrease?: ?float,
     *   mrrIncrease?: ?float,
     *   siteId?: ?string,
     *   countryName?: ?string,
     *   activations?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->arr = $values['arr'] ?? null;
        $this->subscriptions = $values['subscriptions'] ?? null;
        $this->subscriberLoss = $values['subscriberLoss'] ?? null;
        $this->customerChurn = $values['customerChurn'] ?? null;
        $this->subscribers = $values['subscribers'] ?? null;
        $this->mrrGrowthRate = $values['mrrGrowthRate'] ?? null;
        $this->newSubscribers = $values['newSubscribers'] ?? null;
        $this->averageMrr = $values['averageMrr'] ?? null;
        $this->mrr = $values['mrr'] ?? null;
        $this->productName = $values['productName'] ?? null;
        $this->occurredDate = $values['occurredDate'] ?? null;
        $this->cancellations = $values['cancellations'] ?? null;
        $this->revenueChurn = $values['revenueChurn'] ?? null;
        $this->lifetimeValue = $values['lifetimeValue'] ?? null;
        $this->mrrDecrease = $values['mrrDecrease'] ?? null;
        $this->mrrIncrease = $values['mrrIncrease'] ?? null;
        $this->siteId = $values['siteId'] ?? null;
        $this->countryName = $values['countryName'] ?? null;
        $this->activations = $values['activations'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
