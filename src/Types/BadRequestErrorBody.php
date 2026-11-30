<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class BadRequestErrorBody extends JsonSerializableType
{
    /**
     * @var ?string $action The action attempted by the API.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result Indicates an error occurred during the operation.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?BadRequestErrorBodyError $error Detailed error messages for the invalid fields.
     */
    #[JsonProperty('error')]
    public ?BadRequestErrorBodyError $error;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   error?: ?BadRequestErrorBodyError,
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
