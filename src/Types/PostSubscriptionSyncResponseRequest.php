<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class PostSubscriptionSyncResponseRequest extends JsonSerializableType
{
    /**
     * @var ?PostSubscriptionSyncResponseRequestFilter $filter Filter conditions that were applied to generate the report.
     */
    #[JsonProperty('filter')]
    public ?PostSubscriptionSyncResponseRequestFilter $filter;

    /**
     * @var ?array<string> $reportColumns Columns to include in the subscription report (if specified).
     */
    #[JsonProperty('reportColumns'), ArrayType(['string'])]
    public ?array $reportColumns;

    /**
     * @var ?int $pageCount Number of records to return per page.
     */
    #[JsonProperty('pageCount')]
    public ?int $pageCount;

    /**
     * @var ?int $pageNumber Specifies the page number of results to be returned.
     */
    #[JsonProperty('pageNumber')]
    public ?int $pageNumber;

    /**
     * @var ?bool $async Indicates if the report generation was requested asynchronously.
     */
    #[JsonProperty('async')]
    public ?bool $async;

    /**
     * @var ?array<string> $notificationEmails List of emails to notify upon job completion.
     */
    #[JsonProperty('notificationEmails'), ArrayType(['string'])]
    public ?array $notificationEmails;

    /**
     * @param array{
     *   filter?: ?PostSubscriptionSyncResponseRequestFilter,
     *   reportColumns?: ?array<string>,
     *   pageCount?: ?int,
     *   pageNumber?: ?int,
     *   async?: ?bool,
     *   notificationEmails?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->filter = $values['filter'] ?? null;
        $this->reportColumns = $values['reportColumns'] ?? null;
        $this->pageCount = $values['pageCount'] ?? null;
        $this->pageNumber = $values['pageNumber'] ?? null;
        $this->async = $values['async'] ?? null;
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
