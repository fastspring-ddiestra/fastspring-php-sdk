<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class PostSubscriptionSyncResponse extends JsonSerializableType
{
    /**
     * @var ?int $totalRows Total number of rows in the report, across all pages.
     */
    #[JsonProperty('totalRows')]
    public ?int $totalRows;

    /**
     * @var ?array<PostSubscriptionSyncResponseReportItem> $report
     */
    #[JsonProperty('report'), ArrayType([PostSubscriptionSyncResponseReportItem::class])]
    public ?array $report;

    /**
     * @var ?PostSubscriptionSyncResponseRequest $request
     */
    #[JsonProperty('request')]
    public ?PostSubscriptionSyncResponseRequest $request;

    /**
     * @param array{
     *   totalRows?: ?int,
     *   report?: ?array<PostSubscriptionSyncResponseReportItem>,
     *   request?: ?PostSubscriptionSyncResponseRequest,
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
