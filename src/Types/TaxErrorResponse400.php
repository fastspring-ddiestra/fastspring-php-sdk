<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Error payload returned when the request body is invalid (e.g., missing required group fields).
 */
class TaxErrorResponse400 extends JsonSerializableType
{
    /**
     * @var ?string $action Action identifier for the operation.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result Outcome of the operation.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?TaxErrorResponse400Error $error Error details.
     */
    #[JsonProperty('error')]
    public ?TaxErrorResponse400Error $error;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   error?: ?TaxErrorResponse400Error,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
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
