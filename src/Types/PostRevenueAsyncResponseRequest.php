<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class PostRevenueAsyncResponseRequest extends JsonSerializableType
{
    /**
     * @var ?PostRevenueAsyncResponseRequestFilter $filter
     */
    #[JsonProperty('filter')]
    public ?PostRevenueAsyncResponseRequestFilter $filter;

    /**
     * @var ?array<string> $reportColumns Columns to include in the revenue report.
     */
    #[JsonProperty('reportColumns'), ArrayType(['string'])]
    public ?array $reportColumns;

    /**
     * @var ?array<string> $groupBy Fields used to group or aggregate the data.
     */
    #[JsonProperty('groupBy'), ArrayType(['string'])]
    public ?array $groupBy;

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
     *   filter?: ?PostRevenueAsyncResponseRequestFilter,
     *   reportColumns?: ?array<string>,
     *   groupBy?: ?array<string>,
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
        $this->groupBy = $values['groupBy'] ?? null;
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
