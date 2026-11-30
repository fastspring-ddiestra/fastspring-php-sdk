<?php

namespace DFS\Accounts\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Accounts\Types\CreateOneAccountRequestContact;
use DFS\Core\Json\JsonProperty;
use DFS\Accounts\Types\CreateOneAccountRequestLookup;

class CreateOneAccountRequest extends JsonSerializableType
{
    /**
     * @var CreateOneAccountRequestContact $contact
     */
    #[JsonProperty('contact')]
    public CreateOneAccountRequestContact $contact;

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
     * @var ?CreateOneAccountRequestLookup $lookup
     */
    #[JsonProperty('lookup')]
    public ?CreateOneAccountRequestLookup $lookup;

    /**
     * @param array{
     *   contact: CreateOneAccountRequestContact,
     *   language?: ?string,
     *   country?: ?string,
     *   lookup?: ?CreateOneAccountRequestLookup,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->contact = $values['contact'];
        $this->language = $values['language'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->lookup = $values['lookup'] ?? null;
    }
}
