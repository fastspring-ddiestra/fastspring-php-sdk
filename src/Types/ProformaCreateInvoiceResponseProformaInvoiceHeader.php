<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Header details of the proforma invoice.
 */
class ProformaCreateInvoiceResponseProformaInvoiceHeader extends JsonSerializableType
{
    /**
     * @var ?string $currency Currency in which the proforma invoice was generated.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $timezone Timezone of the invoice generation.
     */
    #[JsonProperty('timezone')]
    public ?string $timezone;

    /**
     * @var ?string $language Language of the proforma invoice.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?string $message Message regarding the validity of the invoice.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?string $logoUrl URL of the store logo, if available.
     */
    #[JsonProperty('logoUrl')]
    public ?string $logoUrl;

    /**
     * @var ?int $proFormaInvoiceCreationDate Creation date of the proforma invoice in epoch milliseconds.
     */
    #[JsonProperty('proFormaInvoiceCreationDate')]
    public ?int $proFormaInvoiceCreationDate;

    /**
     * @var ?string $proFormaInvoiceCreationDateDisplay Creation date of the proforma invoice in human-readable format.
     */
    #[JsonProperty('proFormaInvoiceCreationDateDisplay')]
    public ?string $proFormaInvoiceCreationDateDisplay;

    /**
     * @var ?string $proFormaInvoiceCreationDateDisplayIso8601 Creation date of the proforma invoice in ISO 8601 format.
     */
    #[JsonProperty('proFormaInvoiceCreationDateDisplayISO8601')]
    public ?string $proFormaInvoiceCreationDateDisplayIso8601;

    /**
     * @var ?int $proFormaInvoiceExpirationDate Expiration date of the proforma invoice in epoch milliseconds.
     */
    #[JsonProperty('proFormaInvoiceExpirationDate')]
    public ?int $proFormaInvoiceExpirationDate;

    /**
     * @var ?string $proFormaInvoiceExpirationDateDisplay Expiration date of the proforma invoice in human-readable format.
     */
    #[JsonProperty('proFormaInvoiceExpirationDateDisplay')]
    public ?string $proFormaInvoiceExpirationDateDisplay;

    /**
     * @var ?string $proFormaInvoiceExpirationDateDisplayIso8601 Expiration date of the proforma invoice in ISO 8601 format.
     */
    #[JsonProperty('proFormaInvoiceExpirationDateDisplayISO8601')]
    public ?string $proFormaInvoiceExpirationDateDisplayIso8601;

    /**
     * @param array{
     *   currency?: ?string,
     *   timezone?: ?string,
     *   language?: ?string,
     *   message?: ?string,
     *   logoUrl?: ?string,
     *   proFormaInvoiceCreationDate?: ?int,
     *   proFormaInvoiceCreationDateDisplay?: ?string,
     *   proFormaInvoiceCreationDateDisplayIso8601?: ?string,
     *   proFormaInvoiceExpirationDate?: ?int,
     *   proFormaInvoiceExpirationDateDisplay?: ?string,
     *   proFormaInvoiceExpirationDateDisplayIso8601?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->currency = $values['currency'] ?? null;
        $this->timezone = $values['timezone'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->message = $values['message'] ?? null;
        $this->logoUrl = $values['logoUrl'] ?? null;
        $this->proFormaInvoiceCreationDate = $values['proFormaInvoiceCreationDate'] ?? null;
        $this->proFormaInvoiceCreationDateDisplay = $values['proFormaInvoiceCreationDateDisplay'] ?? null;
        $this->proFormaInvoiceCreationDateDisplayIso8601 = $values['proFormaInvoiceCreationDateDisplayIso8601'] ?? null;
        $this->proFormaInvoiceExpirationDate = $values['proFormaInvoiceExpirationDate'] ?? null;
        $this->proFormaInvoiceExpirationDateDisplay = $values['proFormaInvoiceExpirationDateDisplay'] ?? null;
        $this->proFormaInvoiceExpirationDateDisplayIso8601 = $values['proFormaInvoiceExpirationDateDisplayIso8601'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
