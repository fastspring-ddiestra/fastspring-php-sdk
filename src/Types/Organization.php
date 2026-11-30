<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Organization data associated with a contact.
 */
class Organization extends JsonSerializableType
{
    /**
     * @var ?string $organizationId Unique ID for the organization.
     */
    #[JsonProperty('organizationId')]
    public ?string $organizationId;

    /**
     * @var ?string $organizationName Full legal name of the organization.
     */
    #[JsonProperty('organizationName')]
    public ?string $organizationName;

    /**
     * @var ?string $organizationType Type of business entity.
     */
    #[JsonProperty('organizationType')]
    public ?string $organizationType;

    /**
     * @var ?string $organizationReference Optional reference code for this organization.
     */
    #[JsonProperty('organizationReference')]
    public ?string $organizationReference;

    /**
     * @param array{
     *   organizationId?: ?string,
     *   organizationName?: ?string,
     *   organizationType?: ?string,
     *   organizationReference?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->organizationId = $values['organizationId'] ?? null;
        $this->organizationName = $values['organizationName'] ?? null;
        $this->organizationType = $values['organizationType'] ?? null;
        $this->organizationReference = $values['organizationReference'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
