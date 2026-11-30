<?php

namespace DFS\Products\Offers\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Products\Offers\Types\RetrieveOffersRequestType;

class RetrieveOffersRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<RetrieveOffersRequestType> $type A specific type of offer available for the product.
     */
    public ?string $type;

    /**
     * @param array{
     *   type?: ?value-of<RetrieveOffersRequestType>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
    }
}
