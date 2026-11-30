<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Driver information for cross-sell or upsell features.
 */
class GetOrdersByIdItemsItemDriver extends JsonSerializableType
{
    /**
     * @var ?string $type Type of driver, such as cross-sell or upsell.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $path Path or route identifier for the driver.
     */
    #[JsonProperty('path')]
    public ?string $path;

    /**
     * @param array{
     *   type?: ?string,
     *   path?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->path = $values['path'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
