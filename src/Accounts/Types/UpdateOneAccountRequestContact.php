<?php

namespace DFS\Accounts\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateOneAccountRequestContact extends JsonSerializableType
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
     * @var string $email The email address of the designated account contact.
     */
    #[JsonProperty('email')]
    public string $email;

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
     * @param array{
     *   email: string,
     *   first?: ?string,
     *   last?: ?string,
     *   company?: ?string,
     *   phone?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->first = $values['first'] ?? null;
        $this->last = $values['last'] ?? null;
        $this->email = $values['email'];
        $this->company = $values['company'] ?? null;
        $this->phone = $values['phone'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
