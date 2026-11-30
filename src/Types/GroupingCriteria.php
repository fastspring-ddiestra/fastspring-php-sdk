<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * The criteria used to group subscriptions (currency, interval, etc).
 */
class GroupingCriteria extends JsonSerializableType
{
    /**
     * @var ?array<GroupingCriteriaIntervalItem> $interval Allowed billing intervals.
     */
    #[JsonProperty('interval'), ArrayType([GroupingCriteriaIntervalItem::class])]
    public ?array $interval;

    /**
     * @var ?array<string> $currency Allowed currencies.
     */
    #[JsonProperty('currency'), ArrayType(['string'])]
    public ?array $currency;

    /**
     * @var ?array<GroupingCriteriaPaymentMethodsItem> $paymentMethods Allowed payment methods.
     */
    #[JsonProperty('paymentMethods'), ArrayType([GroupingCriteriaPaymentMethodsItem::class])]
    public ?array $paymentMethods;

    /**
     * @param array{
     *   interval?: ?array<GroupingCriteriaIntervalItem>,
     *   currency?: ?array<string>,
     *   paymentMethods?: ?array<GroupingCriteriaPaymentMethodsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->interval = $values['interval'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->paymentMethods = $values['paymentMethods'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
