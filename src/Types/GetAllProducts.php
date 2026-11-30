<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetAllProducts extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?int $page The page number of results returned.
     */
    #[JsonProperty('page')]
    public ?int $page;

    /**
     * @var ?int $limit The limit of how many objects were returned per page.
     */
    #[JsonProperty('limit')]
    public ?int $limit;

    /**
     * @var ?int $nextPage The next page number of results returned.
     */
    #[JsonProperty('nextPage')]
    public ?int $nextPage;

    /**
     * @var ?int $total The total number of product paths returned.
     */
    #[JsonProperty('total')]
    public ?int $total;

    /**
     * @var ?array<string> $products List of product paths.
     */
    #[JsonProperty('products'), ArrayType(['string'])]
    public ?array $products;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   page?: ?int,
     *   limit?: ?int,
     *   nextPage?: ?int,
     *   total?: ?int,
     *   products?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->page = $values['page'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->nextPage = $values['nextPage'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->products = $values['products'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
