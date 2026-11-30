<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * A single report-generation job record.
 */
class GetJobsResponseItem extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the job.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $status Current status of the job (e.g., PENDING, PROCESSING, COMPLETE, FAILED).
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $name Name assigned to the job.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $created Timestamp when the job was created (ISO 8601). The API returns it without a time zone offset (for example `2026-11-17T14:35:19`), so it isn't typed as `date-time`.
     */
    #[JsonProperty('created')]
    public ?string $created;

    /**
     * @var ?string $completeDate Timestamp when the job was completed (ISO 8601). The API returns it without a time zone offset (for example `2026-11-17T14:35:22`), so it isn't typed as `date-time`.
     */
    #[JsonProperty('completeDate')]
    public ?string $completeDate;

    /**
     * @var ?string $downloadUrl URL to download the report once the job is complete.
     */
    #[JsonProperty('downloadUrl')]
    public ?string $downloadUrl;

    /**
     * @var ?array<string> $notificationEmails List of emails to notify upon job completion.
     */
    #[JsonProperty('notificationEmails'), ArrayType(['string'])]
    public ?array $notificationEmails;

    /**
     * @param array{
     *   id?: ?string,
     *   status?: ?string,
     *   name?: ?string,
     *   created?: ?string,
     *   completeDate?: ?string,
     *   downloadUrl?: ?string,
     *   notificationEmails?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->created = $values['created'] ?? null;
        $this->completeDate = $values['completeDate'] ?? null;
        $this->downloadUrl = $values['downloadUrl'] ?? null;
        $this->notificationEmails = $values['notificationEmails'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
