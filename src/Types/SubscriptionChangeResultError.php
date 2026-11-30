<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Error details if the operation failed for this subscription.
 */
class SubscriptionChangeResultError extends JsonSerializableType
{
    /**
     * @var ?string $code Error code.
     */
    #[JsonProperty('code')]
    public ?string $code;

    /**
     * @var ?string $message Error message.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @param array{
     *   code?: ?string,
     *   message?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->code = $values['code'] ?? null;
        $this->message = $values['message'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
