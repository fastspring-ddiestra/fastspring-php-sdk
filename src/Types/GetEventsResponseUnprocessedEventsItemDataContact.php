<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Contact details for the event.
 */
class GetEventsResponseUnprocessedEventsItemDataContact extends JsonSerializableType
{
    /**
     * @var ?string $first First name of the contact.
     */
    #[JsonProperty('first')]
    public ?string $first;

    /**
     * @var ?string $last Last name of the contact.
     */
    #[JsonProperty('last')]
    public ?string $last;

    /**
     * @var ?string $email Email address of the contact.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $company Company name associated with the contact.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?string $phone Contact phone number.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?bool $subscribed Contact subscription status.
     */
    #[JsonProperty('subscribed')]
    public ?bool $subscribed;

    /**
     * @param array{
     *   first?: ?string,
     *   last?: ?string,
     *   email?: ?string,
     *   company?: ?string,
     *   phone?: ?string,
     *   subscribed?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->first = $values['first'] ?? null;
        $this->last = $values['last'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->company = $values['company'] ?? null;
        $this->phone = $values['phone'] ?? null;
        $this->subscribed = $values['subscribed'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
