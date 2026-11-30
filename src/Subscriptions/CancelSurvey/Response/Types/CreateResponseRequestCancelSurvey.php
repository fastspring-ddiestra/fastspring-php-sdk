<?php

namespace DFS\Subscriptions\CancelSurvey\Response\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CreateResponseRequestCancelSurvey extends JsonSerializableType
{
    /**
     * ID of the cancel reason selected during cancellation.
     *
     *
     * If `reasonId` is provided, it overrides `reasonName`.
     *
     *
     * Each ID corresponds to a predefined system reason name:
     *   - 1 – cost
     *   - 2 – need
     *   - 3 – usability
     *   - 4 – support
     *   - 5 – integration
     *   - 6 – alternative
     *   - 7 – other
     *
     * @var value-of<CreateResponseRequestCancelSurveyReasonId> $reasonId
     */
    #[JsonProperty('reasonId')]
    public string $reasonId;

    /**
     * @var ?value-of<CreateResponseRequestCancelSurveyReasonName> $reasonName Optional. Used only if `reasonId` is not provided. Must exactly match a valid reason name.
     */
    #[JsonProperty('reasonName')]
    public ?string $reasonName;

    /**
     * @var ?string $feedbackText Optional freeform feedback submitted by the user.
     */
    #[JsonProperty('feedbackText')]
    public ?string $feedbackText;

    /**
     * @var ?value-of<CreateResponseRequestCancelSurveyLang> $lang Language code used for localizing cancel reason fields.
     */
    #[JsonProperty('lang')]
    public ?string $lang;

    /**
     * @param array{
     *   reasonId: value-of<CreateResponseRequestCancelSurveyReasonId>,
     *   reasonName?: ?value-of<CreateResponseRequestCancelSurveyReasonName>,
     *   feedbackText?: ?string,
     *   lang?: ?value-of<CreateResponseRequestCancelSurveyLang>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->reasonId = $values['reasonId'];
        $this->reasonName = $values['reasonName'] ?? null;
        $this->feedbackText = $values['feedbackText'] ?? null;
        $this->lang = $values['lang'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
