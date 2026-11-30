<?php

namespace DFS\Subscriptions\ProformaInvoice\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CreateProformaInvoiceRequestPricingPrice extends JsonSerializableType
{
    /**
     * @var ?float $usd The price in USD.
     */
    #[JsonProperty('USD')]
    public ?float $usd;

    /**
     * @param array{
     *   usd?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->usd = $values['usd'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
