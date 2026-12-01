<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Cancel survey state of a subscription. For an active subscription the response has `reasons`
 * (the cancel reasons to display); for a subscription that was already canceled it has
 * `cancelSurvey` (the reason and feedback recorded at cancellation) instead.
 */
class CancelSurveyResponse extends JsonSerializableType
{
    /**
     * @var ?string $language Language code used for localized reason fields, or used when the cancel survey was submitted.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?string $site Site identifier for the subscription.
     */
    #[JsonProperty('site')]
    public ?string $site;

    /**
     * @var ?CancelSurveyResponseSubscription $subscription Subscription and product metadata.
     */
    #[JsonProperty('subscription')]
    public ?CancelSurveyResponseSubscription $subscription;

    /**
     * @var ?array<CancelReason> $reasons List of cancel reasons configured for this subscription. Present only when the subscription is active.
     */
    #[JsonProperty('reasons'), ArrayType([CancelReason::class])]
    public ?array $reasons;

    /**
     * @var ?CancelSurveyRecord $cancelSurvey
     */
    #[JsonProperty('cancelSurvey')]
    public ?CancelSurveyRecord $cancelSurvey;

    /**
     * @param array{
     *   language?: ?string,
     *   site?: ?string,
     *   subscription?: ?CancelSurveyResponseSubscription,
     *   reasons?: ?array<CancelReason>,
     *   cancelSurvey?: ?CancelSurveyRecord,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->language = $values['language'] ?? null;
        $this->site = $values['site'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
        $this->reasons = $values['reasons'] ?? null;
        $this->cancelSurvey = $values['cancelSurvey'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
