<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Recipient information for the quote.
 */
class ListAllQuotesResponseEmbeddedQuotesItemRecipient extends JsonSerializableType
{
    /**
     * @var ?string $company Recipient's company name, if any.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?string $email Recipient's email address.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $first Recipient's first name.
     */
    #[JsonProperty('first')]
    public ?string $first;

    /**
     * @var ?string $last Recipient's last name.
     */
    #[JsonProperty('last')]
    public ?string $last;

    /**
     * @var ?string $phone Recipient's phone number.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?string $userId Unique user ID for the recipient, if any.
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
