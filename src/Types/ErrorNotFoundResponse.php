<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;

/**
 * Standard error response for a 404 Not Found status.
 */
class ErrorNotFoundResponse extends JsonSerializableType
{
    /**
     * @var ?string $status Status identifier for the error.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?DateTime $timestamp Time when the error occurred (ISO 8601 format).
     */
    #[JsonProperty('timestamp'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $timestamp;

    /**
     * @var ?string $id Unique trace ID for debugging and request tracking.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $message Summary of the error.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?string $details Additional details about the error.
     */
    #[JsonProperty('details')]
    public ?string $details;

    /**
     * @param array{
     *   status?: ?string,
     *   timestamp?: ?DateTime,
     *   id?: ?string,
     *   message?: ?string,
     *   details?: ?string,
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
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
