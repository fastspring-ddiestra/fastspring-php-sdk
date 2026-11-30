<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Subscription and product metadata.
 */
class CancelSurveyReasonsResponseSubscription extends JsonSerializableType
{
    /**
     * @var ?string $subscriptionId Unique identifier of the subscription.
     */
    #[JsonProperty('subscriptionId')]
    public ?string $subscriptionId;

    /**
     * @var ?CancelSurveyReasonsResponseSubscriptionProduct $product
     */
    #[JsonProperty('product')]
    public ?CancelSurveyReasonsResponseSubscriptionProduct $product;

    /**
     * @param array{
     *   subscriptionId?: ?string,
     *   product?: ?CancelSurveyReasonsResponseSubscriptionProduct,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscriptionId = $values['subscriptionId'] ?? null;
        $this->product = $values['product'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
