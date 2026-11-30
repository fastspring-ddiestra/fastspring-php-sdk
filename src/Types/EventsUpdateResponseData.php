<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Detailed data associated with the event.
 */
class EventsUpdateResponseData extends JsonSerializableType
{
    /**
     * @var ?string $id Identifier associated with the event.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $account Account identifier in the event.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?EventsUpdateResponseDataContact $contact Contact details in the event.
     */
    #[JsonProperty('contact')]
    public ?EventsUpdateResponseDataContact $contact;

    /**
     * @var ?EventsUpdateResponseDataAddress $address Address details associated with the account.
     */
    #[JsonProperty('address')]
    public ?EventsUpdateResponseDataAddress $address;

    /**
     * @var ?string $language Two-letter language code (<a href="https://en.wikipedia.org/wiki/List_of_ISO_639_language_codes">ISO 639</a>).
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?string $country Two-letter country code (<a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2">ISO 3166-1 alpha-2</a>).
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?EventsUpdateResponseDataLookup $lookup
     */
    #[JsonProperty('lookup')]
    public ?EventsUpdateResponseDataLookup $lookup;

    /**
     * @var ?string $url FastSpring account URL.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @param array{
     *   id?: ?string,
     *   account?: ?string,
     *   contact?: ?EventsUpdateResponseDataContact,
     *   address?: ?EventsUpdateResponseDataAddress,
     *   language?: ?string,
     *   country?: ?string,
     *   lookup?: ?EventsUpdateResponseDataLookup,
     *   url?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->contact = $values['contact'] ?? null;
        $this->address = $values['address'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->lookup = $values['lookup'] ?? null;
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
