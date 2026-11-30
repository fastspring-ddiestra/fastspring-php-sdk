<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Response containing cancel survey details for a previously canceled subscription.
 */
class CancelSurveyRecordedResponse extends JsonSerializableType
{
    /**
     * @var ?string $language Language code used when the cancel survey was submitted.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?string $site Site identifier for the subscription.
     */
    #[JsonProperty('site')]
    public ?string $site;

    /**
     * @var ?CancelSurveyRecordedResponseSubscription $subscription Subscription and product metadata.
     */
    #[JsonProperty('subscription')]
    public ?CancelSurveyRecordedResponseSubscription $subscription;

    /**
     * @var CancelSurveyRecord $cancelSurvey
     */
    #[JsonProperty('cancelSurvey')]
    public CancelSurveyRecord $cancelSurvey;

    /**
     * @param array{
     *   cancelSurvey: CancelSurveyRecord,
     *   language?: ?string,
     *   site?: ?string,
     *   subscription?: ?CancelSurveyRecordedResponseSubscription,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->language = $values['language'] ?? null;
        $this->site = $values['site'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
        $this->cancelSurvey = $values['cancelSurvey'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
