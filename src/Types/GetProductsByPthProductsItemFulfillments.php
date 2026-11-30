<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details of fulfillment for the offer.
 */
class GetProductsByPthProductsItemFulfillments extends JsonSerializableType
{
    /**
     * @var ?GetProductsByPthProductsItemFulfillmentsSubAutoAddonFile0 $subAutoAddonFile0 Fulfillment data for a specific item.
     */
    #[JsonProperty('sub-auto-addon_file_0')]
    public ?GetProductsByPthProductsItemFulfillmentsSubAutoAddonFile0 $subAutoAddonFile0;

    /**
     * @param array{
     *   subAutoAddonFile0?: ?GetProductsByPthProductsItemFulfillmentsSubAutoAddonFile0,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subAutoAddonFile0 = $values['subAutoAddonFile0'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
