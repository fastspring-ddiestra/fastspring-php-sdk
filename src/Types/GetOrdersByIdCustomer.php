<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetOrdersByIdCustomer extends JsonSerializableType
{
    /**
     * @var ?string $first Customer first name.
     */
    #[JsonProperty('first')]
    public ?string $first;

    /**
     * @var ?string $last Customer last name.
     */
    #[JsonProperty('last')]
    public ?string $last;

    /**
     * @var ?string $email Customer email address.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $phone Customer phone number.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?bool $subscribed Indicates if customer is subscribed to updates.
     */
    #[JsonProperty('subscribed')]
    public ?bool $subscribed;

    /**
     * @param array{
     *   first?: ?string,
     *   last?: ?string,
     *   email?: ?string,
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
