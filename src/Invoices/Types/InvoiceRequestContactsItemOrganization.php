<?php

namespace DFS\Invoices\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Organization associated with the contact.
 */
class InvoiceRequestContactsItemOrganization extends JsonSerializableType
{
    /**
     * @var ?string $organizationName Legal name of the organization.
     */
    #[JsonProperty('organizationName')]
    public ?string $organizationName;

    /**
     * @var ?string $organizationType Type or classification of the organization.
     */
    #[JsonProperty('organizationType')]
    public ?string $organizationType;

    /**
     * @var ?string $organizationReference Internal or external reference ID for the organization.
     */
    #[JsonProperty('organizationReference')]
    public ?string $organizationReference;

    /**
     * @param array{
     *   organizationName?: ?string,
     *   organizationType?: ?string,
     *   organizationReference?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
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
