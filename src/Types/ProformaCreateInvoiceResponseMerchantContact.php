<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Merchant contact details.
 */
class ProformaCreateInvoiceResponseMerchantContact extends JsonSerializableType
{
    /**
     * @var ?string $merchantName Name of the merchant.
     */
    #[JsonProperty('merchantName')]
    public ?string $merchantName;

    /**
     * @var ?string $merchantAddress Address of the merchant.
     */
    #[JsonProperty('merchantAddress')]
    public ?string $merchantAddress;

    /**
     * @param array{
     *   merchantName?: ?string,
     *   merchantAddress?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->merchantName = $values['merchantName'] ?? null;
        $this->merchantAddress = $values['merchantAddress'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
