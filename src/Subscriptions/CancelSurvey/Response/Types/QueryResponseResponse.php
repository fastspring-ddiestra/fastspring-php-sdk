<?php

namespace DFS\Subscriptions\CancelSurvey\Response\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class QueryResponseResponse extends JsonSerializableType
{
    /**
     * @var ?int $totalRecords Total number of matching cancel survey records.
     */
    #[JsonProperty('totalRecords')]
    public ?int $totalRecords;

    /**
     * @var ?int $totalPages Number of pages based on totalRecords and page size.
     */
    #[JsonProperty('totalPages')]
    public ?int $totalPages;

    /**
     * @var ?array<QueryResponseResponseSurveysItem> $surveys List of cancel survey responses.
     */
    #[JsonProperty('surveys'), ArrayType([QueryResponseResponseSurveysItem::class])]
    public ?array $surveys;

    /**
     * @param array{
     *   totalRecords?: ?int,
     *   totalPages?: ?int,
     *   surveys?: ?array<QueryResponseResponseSurveysItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->totalRecords = $values['totalRecords'] ?? null;
        $this->totalPages = $values['totalPages'] ?? null;
        $this->surveys = $values['surveys'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
