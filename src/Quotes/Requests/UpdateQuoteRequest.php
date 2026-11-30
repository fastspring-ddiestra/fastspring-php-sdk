<?php

namespace DFS\Quotes\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Quotes\Types\UpdateQuoteRequestFulfillmentTerm;
use DFS\Quotes\Types\UpdateQuoteRequestItemsItem;
use DFS\Core\Types\ArrayType;
use DFS\Quotes\Types\UpdateQuoteRequestRecipient;
use DFS\Quotes\Types\UpdateQuoteRequestRecipientAddress;
use DFS\Quotes\Types\UpdateQuoteRequestStatus;
use DFS\Quotes\Types\UpdateQuoteRequestTagsItem;

class UpdateQuoteRequest extends JsonSerializableType
{
    /**
     * @var string $currency Currency code used in the quote.
     */
    #[JsonProperty('currency')]
    public string $currency;

    /**
     * @var int $expirationDateDays Number of days until the quote expires.
     */
    #[JsonProperty('expirationDateDays')]
    public int $expirationDateDays;

    /**
     * @var value-of<UpdateQuoteRequestFulfillmentTerm> $fulfillmentTerm Defines when the quote is fulfilled (e.g., ON_PAYMENT).
     */
    #[JsonProperty('fulfillmentTerm')]
    public string $fulfillmentTerm;

    /**
     * Array of items included in the quote.
     * **Note:** `PUT /quotes/{quote_id}` replaces the entire `items` array. Resend each item's complete `attributes` object on every update, or any attributes not included will be removed.
     *
     * @var array<UpdateQuoteRequestItemsItem> $items
     */
    #[JsonProperty('items'), ArrayType([UpdateQuoteRequestItemsItem::class])]
    public array $items;

    /**
     * @var string $name The name or label associated with the quote.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var UpdateQuoteRequestRecipient $recipient Recipient (contact) information for the quote.
     */
    #[JsonProperty('recipient')]
    public UpdateQuoteRequestRecipient $recipient;

    /**
     * @var UpdateQuoteRequestRecipientAddress $recipientAddress Address of the quote recipient.
     */
    #[JsonProperty('recipientAddress')]
    public UpdateQuoteRequestRecipientAddress $recipientAddress;

    /**
     * @var ?string $coupon Coupon code applied to the quote, if any.
     */
    #[JsonProperty('coupon')]
    public ?string $coupon;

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
     * @var ?value-of<UpdateQuoteRequestStatus> $status Current status of the quote.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?array<UpdateQuoteRequestTagsItem> $tags Array of tag objects attached to the quote.
     */
    #[JsonProperty('tags'), ArrayType([UpdateQuoteRequestTagsItem::class])]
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
     * @var ?string $invoiceId Identifier for the invoice associated with this quote, if any.
     */
    #[JsonProperty('invoiceId')]
    public ?string $invoiceId;

    /**
     * @param array{
     *   currency: string,
     *   expirationDateDays: int,
     *   fulfillmentTerm: value-of<UpdateQuoteRequestFulfillmentTerm>,
     *   items: array<UpdateQuoteRequestItemsItem>,
     *   name: string,
     *   recipient: UpdateQuoteRequestRecipient,
     *   recipientAddress: UpdateQuoteRequestRecipientAddress,
     *   coupon?: ?string,
     *   notes?: ?string,
     *   netTermsDays?: ?int,
     *   status?: ?value-of<UpdateQuoteRequestStatus>,
     *   tags?: ?array<UpdateQuoteRequestTagsItem>,
     *   taxId?: ?string,
     *   source?: ?string,
     *   sourceIp?: ?string,
     *   invoiceId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->currency = $values['currency'];
        $this->expirationDateDays = $values['expirationDateDays'];
        $this->fulfillmentTerm = $values['fulfillmentTerm'];
        $this->items = $values['items'];
        $this->name = $values['name'];
        $this->recipient = $values['recipient'];
        $this->recipientAddress = $values['recipientAddress'];
        $this->coupon = $values['coupon'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->netTermsDays = $values['netTermsDays'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->tags = $values['tags'] ?? null;
        $this->taxId = $values['taxId'] ?? null;
        $this->source = $values['source'] ?? null;
        $this->sourceIp = $values['sourceIp'] ?? null;
        $this->invoiceId = $values['invoiceId'] ?? null;
    }
}
