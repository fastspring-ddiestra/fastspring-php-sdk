<?php

namespace DFS\Subscriptions\CancelSurvey\Response\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Subscriptions\CancelSurvey\Response\Types\CreateResponseRequestCancelSurvey;

class CreateResponseRequest extends JsonSerializableType
{
    /**
     * @var string $subscription Unique ID of the subscription for which the survey is submitted.
     */
    #[JsonProperty('subscription')]
    public string $subscription;

    /**
     * @var CreateResponseRequestCancelSurvey $cancelSurvey
     */
    #[JsonProperty('cancelSurvey')]
    public CreateResponseRequestCancelSurvey $cancelSurvey;

    /**
     * @param array{
     *   subscription: string,
     *   cancelSurvey: CreateResponseRequestCancelSurvey,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->subscription = $values['subscription'];
        $this->cancelSurvey = $values['cancelSurvey'];
    }
}
