<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Response returned upon successful creation of a group.
 */
class CoTermCreateResponse extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the operation.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?string $accountId Account ID associated with the group.
     */
    #[JsonProperty('accountId')]
    public ?string $accountId;

    /**
     * @var ?CoTermGroupObject $coTermGroup
     */
    #[JsonProperty('coTermGroup')]
    public ?CoTermGroupObject $coTermGroup;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   accountId?: ?string,
     *   coTermGroup?: ?CoTermGroupObject,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->accountId = $values['accountId'] ?? null;
        $this->coTermGroup = $values['coTermGroup'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
