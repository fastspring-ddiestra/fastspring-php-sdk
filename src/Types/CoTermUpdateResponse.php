<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Response returned after updating a group (Add/Remove).
 */
class CoTermUpdateResponse extends JsonSerializableType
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
     * @var ?array<SubscriptionChangeResult> $coTermChangesResult Results of the add/remove operation. Contains status or full preview details.
     */
    #[JsonProperty('coTermChangesResult'), ArrayType([SubscriptionChangeResult::class])]
    public ?array $coTermChangesResult;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   coTermChangesResult?: ?array<SubscriptionChangeResult>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->coTermChangesResult = $values['coTermChangesResult'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
