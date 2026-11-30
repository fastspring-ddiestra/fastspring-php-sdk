<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Wrapper object for preview results with pagination and pricing mode metadata.
 */
class TaxResponse extends JsonSerializableType
{
    /**
     * @var ?string $action Action identifier for the operation.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result Outcome of the operation.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?int $page Current page number.
     */
    #[JsonProperty('page')]
    public ?int $page;

    /**
     * @var ?int $limit Page size limit.
     */
    #[JsonProperty('limit')]
    public ?int $limit;

    /**
     * @var ?int $totalItems Total number of items across all result pages.
     */
    #[JsonProperty('totalItems')]
    public ?int $totalItems;

    /**
     * @var ?int $totalPages Total number of pages available.
     */
    #[JsonProperty('totalPages')]
    public ?int $totalPages;

    /**
     * @var ?string $priceMode Pricing mode used when previewing totals.
     */
    #[JsonProperty('priceMode')]
    public ?string $priceMode;

    /**
     * @var ?array<TaxResult> $results Per-region results corresponding to request groups.
     */
    #[JsonProperty('results'), ArrayType([TaxResult::class])]
    public ?array $results;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   page?: ?int,
     *   limit?: ?int,
     *   totalItems?: ?int,
     *   totalPages?: ?int,
     *   priceMode?: ?string,
     *   results?: ?array<TaxResult>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->page = $values['page'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->totalItems = $values['totalItems'] ?? null;
        $this->totalPages = $values['totalPages'] ?? null;
        $this->priceMode = $values['priceMode'] ?? null;
        $this->results = $values['results'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
