<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Support contact details.
 */
class ProformaCreateInvoiceResponseSupportContact extends JsonSerializableType
{
    /**
     * @var ?string $name Name of the support contact.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $email Email address of the support contact.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $url Website of the support contact.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @param array{
     *   name?: ?string,
     *   email?: ?string,
     *   url?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->url = $values['url'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
