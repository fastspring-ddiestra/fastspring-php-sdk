<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpsertSuccessResponse extends JsonSerializableType
{
    /**
     * @var ?string $coupon Path identifier of the coupon that was created or updated.
     */
    #[JsonProperty('coupon')]
    public ?string $coupon;

    /**
     * @var ?value-of<UpsertSuccessResponseAction> $action Indicates whether the coupon was created or updated. Use this field to determine which operation was performed.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @param array{
     *   coupon?: ?string,
     *   action?: ?value-of<UpsertSuccessResponseAction>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->coupon = $values['coupon'] ?? null;
        $this->action = $values['action'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
