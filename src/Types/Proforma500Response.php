<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class Proforma500Response extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The request outcome.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?Proforma500ResponseError $error
     */
    #[JsonProperty('error')]
    public ?Proforma500ResponseError $error;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   error?: ?Proforma500ResponseError,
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
