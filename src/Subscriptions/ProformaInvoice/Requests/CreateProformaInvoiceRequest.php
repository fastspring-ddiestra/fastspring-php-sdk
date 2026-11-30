<?php

namespace DFS\Subscriptions\ProformaInvoice\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Subscriptions\ProformaInvoice\Types\CreateProformaInvoiceRequestLanguage;
use DFS\Subscriptions\ProformaInvoice\Types\CreateProformaInvoiceRequestPricing;

class CreateProformaInvoiceRequest extends JsonSerializableType
{
    /**
     * @var string $subscription Unique identifier for the subscription.
     */
    #[JsonProperty('subscription')]
    public string $subscription;

    /**
     * @var string $product The product identifier.
     */
    #[JsonProperty('product')]
    public string $product;

    /**
     * Indicates whether the invoice should account for proration.
     *
     * If you set prorate to `false`, FastSpring generates a proforma invoice that reflects changes that will take effect at the next renewal date.
     *
     * If you set prorate to `true`, FastSpring generates a proforma invoice that reflects changes that will take effect immediately.
     *
     * Note: Prorated invoices are only valid for one day, as the amount adjusts daily based on the remaining time until the next renewal.
     *
     * @var bool $prorate
     */
    #[JsonProperty('prorate')]
    public bool $prorate;

    /**
     * @var int $quantity The new quantity for the subscription.
     */
    #[JsonProperty('quantity')]
    public int $quantity;

    /**
     * @var ?value-of<CreateProformaInvoiceRequestLanguage> $language The language code for the response.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?CreateProformaInvoiceRequestPricing $pricing
     */
    #[JsonProperty('pricing')]
    public ?CreateProformaInvoiceRequestPricing $pricing;

    /**
     * @param array{
     *   subscription: string,
     *   product: string,
     *   prorate: bool,
     *   quantity: int,
     *   language?: ?value-of<CreateProformaInvoiceRequestLanguage>,
     *   pricing?: ?CreateProformaInvoiceRequestPricing,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->subscription = $values['subscription'];
        $this->product = $values['product'];
        $this->prorate = $values['prorate'];
        $this->quantity = $values['quantity'];
        $this->language = $values['language'] ?? null;
        $this->pricing = $values['pricing'] ?? null;
    }
}
