<?php

namespace DFS\Coupons\Requests;

use DFS\Core\Json\JsonSerializableType;

class RetrieveCouponsRequest extends JsonSerializableType
{
    /**
     * @var ?bool $expand When `true`, expands product path identifiers to full product objects in the `products` array of the response.
     */
    public ?bool $expand;

    /**
     * @param array{
     *   expand?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->expand = $values['expand'] ?? null;
    }
}
