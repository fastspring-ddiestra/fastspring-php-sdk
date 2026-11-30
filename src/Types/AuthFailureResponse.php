<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\Union;

/**
 * Spring Security's default error body, sent by the quote, invoice and data services on authentication failures.
 */
class AuthFailureResponse extends JsonSerializableType
{
    /**
     * @var (
     *    int
     *   |string
     * )|null $timestamp When the request was rejected. The invoice service returns epoch milliseconds (for example `1795609058048`); the quote and data services return an ISO 8601 string (for example `2026-11-25T12:17:33.195+00:00`).
     */
    #[JsonProperty('timestamp'), Union('integer', 'string', 'null')]
    public int|string|null $timestamp;

    /**
     * @var ?int $status
     */
    #[JsonProperty('status')]
    public ?int $status;

    /**
     * @var ?string $error
     */
    #[JsonProperty('error')]
    public ?string $error;

    /**
     * @var ?string $message Error message. Only the data service returns it, usually empty.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?string $path
     */
    #[JsonProperty('path')]
    public ?string $path;

    /**
     * @param array{
     *   timestamp?: (
     *    int
     *   |string
     * )|null,
     *   status?: ?int,
     *   error?: ?string,
     *   message?: ?string,
     *   path?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->timestamp = $values['timestamp'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->error = $values['error'] ?? null;
        $this->message = $values['message'] ?? null;
        $this->path = $values['path'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
