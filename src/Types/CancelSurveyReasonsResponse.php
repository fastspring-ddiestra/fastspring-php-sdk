<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Response containing available cancel reasons for an active subscription.
 */
class CancelSurveyReasonsResponse extends JsonSerializableType
{
    /**
     * @var ?string $language Language code used for localized reason fields.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?string $site Site identifier for the subscription.
     */
    #[JsonProperty('site')]
    public ?string $site;

    /**
     * @var ?CancelSurveyReasonsResponseSubscription $subscription Subscription and product metadata.
     */
    #[JsonProperty('subscription')]
    public ?CancelSurveyReasonsResponseSubscription $subscription;

    /**
     * @var array<CancelReason> $reasons List of cancel reasons configured for this subscription.
     */
    #[JsonProperty('reasons'), ArrayType([CancelReason::class])]
    public array $reasons;

    /**
     * @param array{
     *   reasons: array<CancelReason>,
     *   language?: ?string,
     *   site?: ?string,
     *   subscription?: ?CancelSurveyReasonsResponseSubscription,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->language = $values['language'] ?? null;
        $this->site = $values['site'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
        $this->reasons = $values['reasons'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
