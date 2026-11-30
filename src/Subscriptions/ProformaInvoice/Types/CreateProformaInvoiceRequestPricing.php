<?php

namespace DFS\Subscriptions\ProformaInvoice\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CreateProformaInvoiceRequestPricing extends JsonSerializableType
{
    /**
     * @var ?CreateProformaInvoiceRequestPricingPrice $price
     */
    #[JsonProperty('price')]
    public ?CreateProformaInvoiceRequestPricingPrice $price;

    /**
     * @param array{
     *   price?: ?CreateProformaInvoiceRequestPricingPrice,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->price = $values['price'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
