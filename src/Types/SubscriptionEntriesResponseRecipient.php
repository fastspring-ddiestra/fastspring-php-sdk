<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Recipient details.
 */
class SubscriptionEntriesResponseRecipient extends JsonSerializableType
{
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
     * @var ?string $email Recipient's email address.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $company Company name associated with the recipient.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var ?string $phone Recipient's phone number.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?bool $subscribed Whether the recipient is subscribed to updates.
     */
    #[JsonProperty('subscribed')]
    public ?bool $subscribed;

    /**
     * @var ?string $account Account identifier associated with the recipient.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?SubscriptionEntriesResponseRecipientAddress $address Address details of the recipient.
     */
    #[JsonProperty('address')]
    public ?SubscriptionEntriesResponseRecipientAddress $address;

    /**
     * @param array{
     *   first?: ?string,
     *   last?: ?string,
     *   email?: ?string,
     *   company?: ?string,
     *   phone?: ?string,
     *   subscribed?: ?bool,
     *   account?: ?string,
     *   address?: ?SubscriptionEntriesResponseRecipientAddress,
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
