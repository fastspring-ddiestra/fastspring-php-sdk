<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class PostRevenueSyncResponse extends JsonSerializableType
{
    /**
     * @var ?int $totalRows Total number of rows in the report, across all pages.
     */
    #[JsonProperty('totalRows')]
    public ?int $totalRows;

    /**
     * @var ?array<PostRevenueSyncResponseReportItem> $report
     */
    #[JsonProperty('report'), ArrayType([PostRevenueSyncResponseReportItem::class])]
    public ?array $report;

    /**
     * @var ?PostRevenueSyncResponseRequest $request
     */
    #[JsonProperty('request')]
    public ?PostRevenueSyncResponseRequest $request;

    /**
     * @param array{
     *   totalRows?: ?int,
     *   report?: ?array<PostRevenueSyncResponseReportItem>,
     *   request?: ?PostRevenueSyncResponseRequest,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->totalRows = $values['totalRows'] ?? null;
        $this->report = $values['report'] ?? null;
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
