<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Information about the user who created this quote.
 */
class ListAllQuotesResponseEmbeddedQuotesItemCreatedBy extends JsonSerializableType
{
    /**
     * @var ?string $company Company name of the creator.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?string $email Email address of the creator.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $first First name of the creator.
     */
    #[JsonProperty('first')]
    public ?string $first;

    /**
     * @var ?string $last Last name of the creator.
     */
    #[JsonProperty('last')]
    public ?string $last;

    /**
     * @var ?string $phone Phone number of the creator.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?string $userId Unique user ID associated with the creator, if available.
     */
    #[JsonProperty('userId')]
    public ?string $userId;

    /**
     * @param array{
     *   company?: ?string,
     *   email?: ?string,
     *   first?: ?string,
     *   last?: ?string,
     *   phone?: ?string,
     *   userId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->company = $values['company'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->first = $values['first'] ?? null;
        $this->last = $values['last'] ?? null;
        $this->phone = $values['phone'] ?? null;
        $this->userId = $values['userId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
