<?php

namespace DFS\Accounts\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Accounts\Types\UpdateOneAccountRequestContact;
use DFS\Core\Json\JsonProperty;
use DFS\Accounts\Types\UpdateOneAccountRequestLookup;
use DFS\Accounts\Types\UpdateOneAccountRequestAddress;

class UpdateOneAccountRequest extends JsonSerializableType
{
    /**
     * @var ?UpdateOneAccountRequestContact $contact
     */
    #[JsonProperty('contact')]
    public ?UpdateOneAccountRequestContact $contact;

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
     * @var ?UpdateOneAccountRequestLookup $lookup
     */
    #[JsonProperty('lookup')]
    public ?UpdateOneAccountRequestLookup $lookup;

    /**
     * @var ?UpdateOneAccountRequestAddress $address Account holder address information
     */
    #[JsonProperty('address')]
    public ?UpdateOneAccountRequestAddress $address;

    /**
     * @var ?string $taxExemptionData Tax exemption information for the account
     */
    #[JsonProperty('taxExemptionData')]
    public ?string $taxExemptionData;

    /**
     * @param array{
     *   contact?: ?UpdateOneAccountRequestContact,
     *   language?: ?string,
     *   country?: ?string,
     *   lookup?: ?UpdateOneAccountRequestLookup,
     *   address?: ?UpdateOneAccountRequestAddress,
     *   taxExemptionData?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->contact = $values['contact'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->lookup = $values['lookup'] ?? null;
        $this->address = $values['address'] ?? null;
        $this->taxExemptionData = $values['taxExemptionData'] ?? null;
    }
}
