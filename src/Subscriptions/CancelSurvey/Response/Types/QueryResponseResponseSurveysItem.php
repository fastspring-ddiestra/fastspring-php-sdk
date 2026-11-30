<?php

namespace DFS\Subscriptions\CancelSurvey\Response\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class QueryResponseResponseSurveysItem extends JsonSerializableType
{
    /**
     * @var ?string $id Unique ID of the cancel survey response.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $subscriptionId ID of the subscription associated with the response.
     */
    #[JsonProperty('subscriptionId')]
    public ?string $subscriptionId;

    /**
     * @var ?string $reasonId ID of the cancel reason.
     */
    #[JsonProperty('reasonId')]
    public ?string $reasonId;

    /**
     * @var ?string $name Predefined name for the cancel reason.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $displayName Label shown to the user.
     */
    #[JsonProperty('displayName')]
    public ?string $displayName;

    /**
     * @var ?string $lang Language code used for the survey.
     */
    #[JsonProperty('lang')]
    public ?string $lang;

    /**
     * @var ?string $description Long-form explanation of the cancel reason.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $feedbackText Freeform feedback text submitted with the survey.
     */
    #[JsonProperty('feedbackText')]
    public ?string $feedbackText;

    /**
     * @var ?string $site ID of the site associated with the subscription.
     */
    #[JsonProperty('site')]
    public ?string $site;

    /**
     * @var ?string $productPath Product path of the canceled subscription.
     */
    #[JsonProperty('productPath')]
    public ?string $productPath;

    /**
     * @var ?string $creationTime Timestamp when the cancel survey response was created.
     */
    #[JsonProperty('creationTime')]
    public ?string $creationTime;

    /**
     * @param array{
     *   id?: ?string,
     *   subscriptionId?: ?string,
     *   reasonId?: ?string,
     *   name?: ?string,
     *   displayName?: ?string,
     *   lang?: ?string,
     *   description?: ?string,
     *   feedbackText?: ?string,
     *   site?: ?string,
     *   productPath?: ?string,
     *   creationTime?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->subscriptionId = $values['subscriptionId'] ?? null;
        $this->reasonId = $values['reasonId'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->displayName = $values['displayName'] ?? null;
        $this->lang = $values['lang'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->feedbackText = $values['feedbackText'] ?? null;
        $this->site = $values['site'] ?? null;
        $this->productPath = $values['productPath'] ?? null;
        $this->creationTime = $values['creationTime'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
