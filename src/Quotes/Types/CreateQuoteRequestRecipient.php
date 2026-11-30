<?php

namespace DFS\Quotes\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Recipient (contact) information for the quote.
 */
class CreateQuoteRequestRecipient extends JsonSerializableType
{
    /**
     * @var ?string $company Recipient's company name, if any.
     */
    #[JsonProperty('company')]
    public ?string $company;

    /**
     * @var string $email Recipient's email address.
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var string $first Recipient's first name.
     */
    #[JsonProperty('first')]
    public string $first;

    /**
     * @var string $last Recipient's last name.
     */
    #[JsonProperty('last')]
    public string $last;

    /**
     * @var ?string $phone Phone number of the contact, if any.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @param array{
     *   email: string,
     *   first: string,
     *   last: string,
     *   company?: ?string,
     *   phone?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->company = $values['company'] ?? null;
        $this->email = $values['email'];
        $this->first = $values['first'];
        $this->last = $values['last'];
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
