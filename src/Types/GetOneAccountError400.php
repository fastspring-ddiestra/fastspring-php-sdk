<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetOneAccountError400 extends JsonSerializableType
{
    /**
     * @var ?string $id The unique account identifier.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $account The unique account identifier.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The outcome of the API request, indicating an error.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?GetOneAccountError400Error $error
     */
    #[JsonProperty('error')]
    public ?GetOneAccountError400Error $error;

    /**
     * @param array{
     *   id?: ?string,
     *   account?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     *   error?: ?GetOneAccountError400Error,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->account = $values['account'] ?? null;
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
