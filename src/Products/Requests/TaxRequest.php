<?php

namespace DFS\Products\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Types\TaxGroup;
use DFS\Core\Types\ArrayType;

class TaxRequest extends JsonSerializableType
{
    /**
     * @var ?int $page Page number for paginated results.
     */
    #[JsonProperty('page')]
    public ?int $page;

    /**
     * @var ?int $limit Maximum number of items across all groups to include per page.
     */
    #[JsonProperty('limit')]
    public ?int $limit;

    /**
     * @var array<TaxGroup> $groups One or more country/currency groups to evaluate in a single call.
     */
    #[JsonProperty('groups'), ArrayType([TaxGroup::class])]
    public array $groups;

    /**
     * @param array{
     *   groups: array<TaxGroup>,
     *   page?: ?int,
     *   limit?: ?int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->page = $values['page'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->groups = $values['groups'];
    }
}
