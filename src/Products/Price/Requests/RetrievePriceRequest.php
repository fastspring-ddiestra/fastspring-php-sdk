<?php

namespace DFS\Products\Price\Requests;

use DFS\Core\Json\JsonSerializableType;

class RetrievePriceRequest extends JsonSerializableType
{
    /**
     * @var ?string $country The country for which the product price is being requested. This helps filter pricing based on the country's specific pricing rules or regional offers (e.g., "US", "DE").
     */
    public ?string $country;

    /**
     * @var ?string $currency The currency in which the product price should be displayed. This allows the system to return the price in a specific currency (e.g., "USD", "EUR").
     */
    public ?string $currency;

    /**
     * @param array{
     *   country?: ?string,
     *   currency?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->country = $values['country'] ?? null;
        $this->currency = $values['currency'] ?? null;
    }
}
