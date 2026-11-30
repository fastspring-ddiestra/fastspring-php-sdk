<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * The cancel survey the customer submitted. Empty when the subscription was canceled without a survey response.
 */
class CancelSurveyRecord extends JsonSerializableType
{
    /**
     * @var ?string $reasonId ID of the cancel reason.
     */
    #[JsonProperty('reasonId')]
    public ?string $reasonId;

    /**
     * @var ?string $name Name of the cancel reason.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $displayName Display name of the cancel reason shown to users.
     */
    #[JsonProperty('displayName')]
    public ?string $displayName;

    /**
     * @var ?string $description Long-form explanation of the cancel reason.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $feedbackText Freeform feedback provided by the customer.
     */
    #[JsonProperty('feedbackText')]
    public ?string $feedbackText;

    /**
     * @var ?string $lang ISO 639-1 language code of the survey.
     */
    #[JsonProperty('lang')]
    public ?string $lang;

    /**
     * @param array{
     *   reasonId?: ?string,
     *   name?: ?string,
     *   displayName?: ?string,
     *   description?: ?string,
     *   feedbackText?: ?string,
     *   lang?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->reasonId = $values['reasonId'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->displayName = $values['displayName'] ?? null;
        $this->description = $values['description'] ?? null;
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
