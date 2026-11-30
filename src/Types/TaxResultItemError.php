<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Error result for an item that could not be evaluated.
 */
class TaxResultItemError extends JsonSerializableType
{
    /**
     * @var ?TaxResultItemErrorError $error Error payload when previewing the item failed.
     */
    #[JsonProperty('error')]
    public ?TaxResultItemErrorError $error;

    /**
     * @param array{
     *   error?: ?TaxResultItemErrorError,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
