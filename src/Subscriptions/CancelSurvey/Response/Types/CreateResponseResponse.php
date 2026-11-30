<?php

namespace DFS\Subscriptions\CancelSurvey\Response\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CreateResponseResponse extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the cancel survey record.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $reasonId The cancel reason ID that was saved.
     */
    #[JsonProperty('reasonId')]
    public ?string $reasonId;

    /**
     * @var ?string $name Predefined name for the cancel reason.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $displayName Label shown to the user in the cancel survey.
     */
    #[JsonProperty('displayName')]
    public ?string $displayName;

    /**
     * @var ?string $description Long-form explanation of the cancel reason.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $feedbackText User-submitted feedback captured during the cancellation.
     */
    #[JsonProperty('feedbackText')]
    public ?string $feedbackText;

    /**
     * @var ?string $lang Language code used when the cancel survey was submitted.
     */
    #[JsonProperty('lang')]
    public ?string $lang;

    /**
     * @param array{
     *   id?: ?string,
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
        $this->id = $values['id'] ?? null;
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
