<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class DeleteCodesSuccessResponse extends JsonSerializableType
{
    /**
     * @var ?string $coupon Path identifier of the coupon whose codes were deleted.
     */
    #[JsonProperty('coupon')]
    public ?string $coupon;

    /**
     * @var ?array<string> $codesDeleted The codes that were deleted.
     */
    #[JsonProperty('codes deleted'), ArrayType(['string'])]
    public ?array $codesDeleted;

    /**
     * @var ?string $action The operation performed.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?value-of<DeleteCodesSuccessResponseResult> $result Indicates the operation succeeded.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @param array{
     *   coupon?: ?string,
     *   codesDeleted?: ?array<string>,
     *   action?: ?string,
     *   result?: ?value-of<DeleteCodesSuccessResponseResult>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->coupon = $values['coupon'] ?? null;
        $this->codesDeleted = $values['codesDeleted'] ?? null;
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
