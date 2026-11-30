<?php

namespace DFS\Quotes\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Quotes\Types\CreateQuoteRequestItemsItem;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DFS\Quotes\Types\CreateQuoteRequestRecipient;
use DFS\Quotes\Types\CreateQuoteRequestRecipientAddress;
use DFS\Quotes\Types\CreateQuoteRequestFulfillmentTerm;
use DFS\Quotes\Types\CreateQuoteRequestTagsItem;

class CreateQuoteRequest extends JsonSerializableType
{
    /**
     * @var array<CreateQuoteRequestItemsItem> $items Array of items included in the quote.
     */
    #[JsonProperty('items'), ArrayType([CreateQuoteRequestItemsItem::class])]
    public array $items;

    /**
     * @var string $name The name or label associated with the quote.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var CreateQuoteRequestRecipient $recipient Recipient (contact) information for the quote.
     */
    #[JsonProperty('recipient')]
    public CreateQuoteRequestRecipient $recipient;

    /**
     * @var CreateQuoteRequestRecipientAddress $recipientAddress Address of the quote recipient.
     */
    #[JsonProperty('recipientAddress')]
    public CreateQuoteRequestRecipientAddress $recipientAddress;

    /**
     * @var ?string $coupon Coupon code applied to the quote, if any.
     */
    #[JsonProperty('coupon')]
    public ?string $coupon;

    /**
     * @var ?string $currency Currency code used in the quote.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?int $expirationDateDays Number of days until the quote expires.
     */
    #[JsonProperty('expirationDateDays')]
    public ?int $expirationDateDays;

    /**
     * @var ?value-of<CreateQuoteRequestFulfillmentTerm> $fulfillmentTerm Defines when the quote is fulfilled (e.g., ON_PAYMENT).
     */
    #[JsonProperty('fulfillmentTerm')]
    public ?string $fulfillmentTerm;

    /**
     * @var ?string $notes Additional notes for the quote.
     */
    #[JsonProperty('notes')]
    public ?string $notes;

    /**
     * @var ?int $netTermsDays Number of days for net payment terms.
     */
    #[JsonProperty('netTermsDays')]
    public ?int $netTermsDays;

    /**
     * @var ?array<CreateQuoteRequestTagsItem> $tags Array of tag objects attached to the quote.
     */
    #[JsonProperty('tags'), ArrayType([CreateQuoteRequestTagsItem::class])]
    public ?array $tags;

    /**
     * @var ?string $taxId Tax ID associated with the quote, if any.
     */
    #[JsonProperty('taxId')]
    public ?string $taxId;

    /**
     * @var ?string $source Source from which the quote was generated (e.g., MANAGER).
     */
    #[JsonProperty('source')]
    public ?string $source;

    /**
     * @var ?string $sourceIp IP address from which the quote was created or updated.
     */
    #[JsonProperty('sourceIP')]
    public ?string $sourceIp;

    /**
     * @param array{
     *   items: array<CreateQuoteRequestItemsItem>,
     *   name: string,
     *   recipient: CreateQuoteRequestRecipient,
     *   recipientAddress: CreateQuoteRequestRecipientAddress,
     *   coupon?: ?string,
     *   currency?: ?string,
     *   expirationDateDays?: ?int,
     *   fulfillmentTerm?: ?value-of<CreateQuoteRequestFulfillmentTerm>,
     *   notes?: ?string,
     *   netTermsDays?: ?int,
     *   tags?: ?array<CreateQuoteRequestTagsItem>,
     *   taxId?: ?string,
     *   source?: ?string,
     *   sourceIp?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->items = $values['items'];
        $this->name = $values['name'];
        $this->recipient = $values['recipient'];
        $this->recipientAddress = $values['recipientAddress'];
        $this->coupon = $values['coupon'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->expirationDateDays = $values['expirationDateDays'] ?? null;
        $this->fulfillmentTerm = $values['fulfillmentTerm'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->netTermsDays = $values['netTermsDays'] ?? null;
        $this->tags = $values['tags'] ?? null;
        $this->taxId = $values['taxId'] ?? null;
        $this->source = $values['source'] ?? null;
        $this->sourceIp = $values['sourceIp'] ?? null;
    }
}
