<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetOneAccountContact extends JsonSerializableType
{
    /**
     * @var ?string $first The first name of the designated account contact.
     */
    #[JsonProperty('first')]
    public ?string $first;

    /**
     * @var ?string $last The last name of the designated account contact.
     */
    #[JsonProperty('last')]
    public ?string $last;

    /**
     * @var ?string $email The email address of the designated account contact.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $company The company of the designated account contact.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?string $phone The telephone number of the designated account contact.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?bool $subscribed A boolean indicating whether an account includes a subscription or not.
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
