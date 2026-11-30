<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class PostSubscriptionAsyncResponse extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the asynchronous job generating the subscription report.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $name Name assigned to the subscription report job.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $status Current status of the asynchronous report generation (e.g., PROCESSING, COMPLETED, FAILED).
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?PostSubscriptionAsyncResponseRequest $request
     */
    #[JsonProperty('request')]
    public ?PostSubscriptionAsyncResponseRequest $request;

    /**
     * @param array{
     *   id?: ?string,
     *   name?: ?string,
     *   status?: ?string,
     *   request?: ?PostSubscriptionAsyncResponseRequest,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->request = $values['request'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
