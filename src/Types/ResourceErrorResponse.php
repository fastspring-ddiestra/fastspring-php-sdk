<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Error body returned by the account, order, product and subscription resources.
 */
class ResourceErrorResponse extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $account
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var string $action
     */
    #[JsonProperty('action')]
    public string $action;

    /**
     * @var value-of<ResourceErrorResponseResult> $result
     */
    #[JsonProperty('result')]
    public string $result;

    /**
     * @var array<string, string> $error Map of field name to error message.
     */
    #[JsonProperty('error'), ArrayType(['string' => 'string'])]
    public array $error;

    /**
     * @param array{
     *   action: string,
     *   result: value-of<ResourceErrorResponseResult>,
     *   error: array<string, string>,
     *   id?: ?string,
     *   account?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->action = $values['action'];
        $this->result = $values['result'];
        $this->error = $values['error'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
