<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetOrdersByIdRecipient extends JsonSerializableType
{
    /**
     * @var ?string $first Recipient first name.
     */
    #[JsonProperty('first')]
    public ?string $first;

    /**
     * @var ?string $last Recipient last name.
     */
    #[JsonProperty('last')]
    public ?string $last;

    /**
     * @var ?string $email Recipient email address.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $company Recipient associated company.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?string $phone Recipient phone number.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?bool $subscribed Indicates if customer is subscribed to updates.
     */
    #[JsonProperty('subscribed')]
    public ?bool $subscribed;

    /**
     * @var ?string $account FastSpring-generated customer account ID.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?GetOrdersByIdRecipientAddress $address
     */
    #[JsonProperty('address')]
    public ?GetOrdersByIdRecipientAddress $address;

    /**
     * @param array{
     *   first?: ?string,
     *   last?: ?string,
     *   email?: ?string,
     *   company?: ?string,
     *   phone?: ?string,
     *   subscribed?: ?bool,
     *   account?: ?string,
     *   address?: ?GetOrdersByIdRecipientAddress,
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
        $this->account = $values['account'] ?? null;
        $this->address = $values['address'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
