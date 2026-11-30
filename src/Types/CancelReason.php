<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Metadata for cancel reasons displayed in the survey.
 */
class CancelReason extends JsonSerializableType
{
    /**
     * @var ?value-of<CancelReasonId> $id Unique ID for the cancel reason.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?value-of<CancelReasonName> $name Predefined name for the cancel reason.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $displayName Label shown to users in the cancel survey UI.
     */
    #[JsonProperty('displayName')]
    public ?string $displayName;

    /**
     * @var ?bool $enabled Whether the reason is currently shown in the survey.
     */
    #[JsonProperty('enabled')]
    public ?bool $enabled;

    /**
     * @var ?string $description Long-form explanation of the reason shown in the UI.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @param array{
     *   id?: ?value-of<CancelReasonId>,
     *   name?: ?value-of<CancelReasonName>,
     *   displayName?: ?string,
     *   enabled?: ?bool,
     *   description?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->displayName = $values['displayName'] ?? null;
        $this->enabled = $values['enabled'] ?? null;
        $this->description = $values['description'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
