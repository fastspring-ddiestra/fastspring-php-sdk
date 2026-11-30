<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Schema for an error response indicating a bad request or other invalid state.
 */
class PostSubscriptionResponseBad extends JsonSerializableType
{
    /**
     * @var ?string $status HTTP status code.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $timestamp Timestamp indicating when the error occurred.
     */
    #[JsonProperty('timestamp')]
    public ?string $timestamp;

    /**
     * @var ?string $id A unique identifier for this particular error instance.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $message An error message describing the issue.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?string $details Additional details or context about the error, if available.
     */
    #[JsonProperty('details')]
    public ?string $details;

    /**
     * @var ?array<PostSubscriptionResponseBadErrorsItem> $errors
     */
    #[JsonProperty('errors'), ArrayType([PostSubscriptionResponseBadErrorsItem::class])]
    public ?array $errors;

    /**
     * @param array{
     *   status?: ?string,
     *   timestamp?: ?string,
     *   id?: ?string,
     *   message?: ?string,
     *   details?: ?string,
     *   errors?: ?array<PostSubscriptionResponseBadErrorsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->status = $values['status'] ?? null;
        $this->timestamp = $values['timestamp'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->message = $values['message'] ?? null;
        $this->details = $values['details'] ?? null;
        $this->errors = $values['errors'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
