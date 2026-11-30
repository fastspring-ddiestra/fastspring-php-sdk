<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class CreateOneAccountResponse extends JsonSerializableType
{
    /**
     * @var ?string $account The unique account identifier.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?string $id The unique account identifier.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result Indicates that the request has succeeded or failed.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @param array{
     *   account?: ?string,
     *   id?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->account = $values['account'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
