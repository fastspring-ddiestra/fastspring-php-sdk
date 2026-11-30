<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Subscription and product metadata.
 */
class CancelSurveyRecordedResponseSubscription extends JsonSerializableType
{
    /**
     * @var ?string $subscriptionId Unique ID of the subscription.
     */
    #[JsonProperty('subscriptionId')]
    public ?string $subscriptionId;

    /**
     * @var ?CancelSurveyRecordedResponseSubscriptionProduct $product
     */
    #[JsonProperty('product')]
    public ?CancelSurveyRecordedResponseSubscriptionProduct $product;

    /**
     * @param array{
     *   subscriptionId?: ?string,
     *   product?: ?CancelSurveyRecordedResponseSubscriptionProduct,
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
