<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateSubscriptionResponseSubscriptionsItem extends JsonSerializableType
{
    /**
     * @var ?string $subscription The unique identifier of the subscription.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $action The action performed on the subscription.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?bool $prorated Indicates whether proration was applied to the subscription update.
     */
    #[JsonProperty('prorated')]
    public ?bool $prorated;

    /**
     * @var ?UpdateSubscriptionResponseSubscriptionsItemProration $proration Details of proration calculations, if applicable.
     */
    #[JsonProperty('proration')]
    public ?UpdateSubscriptionResponseSubscriptionsItemProration $proration;

    /**
     * @param array{
     *   subscription?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     *   prorated?: ?bool,
     *   proration?: ?UpdateSubscriptionResponseSubscriptionsItemProration,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscription = $values['subscription'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->prorated = $values['prorated'] ?? null;
        $this->proration = $values['proration'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
