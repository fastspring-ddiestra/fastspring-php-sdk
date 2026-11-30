<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;

/**
 * Details of the generated proforma invoice.
 */
class ProformaCreateInvoiceResponseInvoice extends JsonSerializableType
{
    /**
     * @var ?string $id The invoice ID.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $subscription The subscription ID.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?string $product The product identifier.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?int $quantity The new quantity for the subscription.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?ProformaCreateInvoiceResponseInvoiceTotalPrice $totalPrice Total price of the subscription.
     */
    #[JsonProperty('total_price')]
    public ?ProformaCreateInvoiceResponseInvoiceTotalPrice $totalPrice;

    /**
     * @var ?bool $prorated Indicates if the invoice is prorated.
     */
    #[JsonProperty('prorated')]
    public ?bool $prorated;

    /**
     * @var ?string $language Language of the proforma invoice.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?DateTime $createdAt Timestamp when the invoice was created.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @param array{
     *   id?: ?string,
     *   subscription?: ?string,
     *   product?: ?string,
     *   quantity?: ?int,
     *   totalPrice?: ?ProformaCreateInvoiceResponseInvoiceTotalPrice,
     *   prorated?: ?bool,
     *   language?: ?string,
     *   createdAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
        $this->product = $values['product'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->totalPrice = $values['totalPrice'] ?? null;
        $this->prorated = $values['prorated'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
