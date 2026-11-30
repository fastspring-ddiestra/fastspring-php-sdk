<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Title for the setup fee.
 */
class GetProductsByPthProductsItemPricingSetupFeeTitle extends JsonSerializableType
{
    /**
     * @var ?string $en The title of the setup fee in English.
     */
    #[JsonProperty('en')]
    public ?string $en;

    /**
     * @param array{
     *   en?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->en = $values['en'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
