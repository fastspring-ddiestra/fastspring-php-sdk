<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Customer details associated with the order.
 */
class SubscriptionEntriesResponseItemOrderCustomer extends JsonSerializableType
{
    /**
     * @var ?string $first Customer's first name.
     */
    #[JsonProperty('first')]
    public ?string $first;

    /**
     * @var ?string $last Customer's last name.
     */
    #[JsonProperty('last')]
    public ?string $last;

    /**
     * @var ?string $email Customer's email address.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $company Company name associated with the customer, if applicable.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?string $phone Customer's phone number.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?bool $subscribed Whether the customer is subscribed to updates.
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
