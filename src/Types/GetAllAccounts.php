<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DFS\Core\Types\Union;

class GetAllAccounts extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result Indicates that the request has succeeded or failed.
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
     * @var ?int $total The total number of accounts returned.
     */
    #[JsonProperty('total')]
    public ?int $total;

    /**
     * @var ?array<(
     *    string
     *   |GetOneAccount
     * )> $accounts Either a list of account ID strings (when the call was made with no filter parameters) or a list of full account objects (when the call was made with a filter such as `email`).
     */
    #[JsonProperty('accounts'), ArrayType([new Union('string', GetOneAccount::class)])]
    public ?array $accounts;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   page?: ?int,
     *   limit?: ?int,
     *   nextPage?: ?int,
     *   total?: ?int,
     *   accounts?: ?array<(
     *    string
     *   |GetOneAccount
     * )>,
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
        $this->accounts = $values['accounts'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
