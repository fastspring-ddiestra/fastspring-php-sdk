<?php

namespace DFS\Products\Price\Requests;

use DFS\Core\Json\JsonSerializableType;

class ListPriceRequest extends JsonSerializableType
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
     * @var ?int $limit Limits the number of objects returned per page (default limit is 50).
     */
    public ?int $limit;

    /**
     * @var ?int $page Specifies the page number of results to be returned; used together with limit to control pagination.
     */
    public ?int $page;

    /**
     * @param array{
     *   country?: ?string,
     *   currency?: ?string,
     *   limit?: ?int,
     *   page?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->country = $values['country'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->page = $values['page'] ?? null;
    }
}
