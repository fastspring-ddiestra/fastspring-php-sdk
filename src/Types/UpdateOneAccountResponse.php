<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class UpdateOneAccountResponse extends JsonSerializableType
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
     * @var ?string $result Indicates that the request has succeeded or failed.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?array<RetrieveUpdateAccountResponse> $accounts
     */
    #[JsonProperty('accounts'), ArrayType([RetrieveUpdateAccountResponse::class])]
    public ?array $accounts;

    /**
     * @param array{
     *   id?: ?string,
     *   account?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     *   accounts?: ?array<RetrieveUpdateAccountResponse>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->accounts = $values['accounts'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
