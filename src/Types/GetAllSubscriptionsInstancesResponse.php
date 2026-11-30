<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;
use DFS\Core\Types\Union;

/**
 * Response schema for listing subscriptions.
 *
 * The `subscriptions` array has two possible shapes depending on whether
 * query parameters were supplied on the request:
 *
 * - **No query params** — `subscriptions` is an array of subscription
 *   ID strings. Pagination fields (`page`, `limit`, `total`) are absent.
 * - **With one or more filters** (`accountId`, `status`, `event`,
 *   `products`, `scope`, `begin`/`end`, `page`, `limit`) — each item is a
 *   full subscription object (same shape as `GetASubscriptionResponse`),
 *   and the pagination fields are populated.
 *
 * Consumers should inspect each `subscriptions[i]` element at runtime
 * and branch on whether it is a string or an object.
 */
class GetAllSubscriptionsInstancesResponse extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the API request (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?int $page Current page number. Only returned when the request included query parameters.
     */
    #[JsonProperty('page')]
    public ?int $page;

    /**
     * @var ?int $limit Maximum number of results per page. Only returned when the request included query parameters.
     */
    #[JsonProperty('limit')]
    public ?int $limit;

    /**
     * @var ?int $nextPage The next page number of results, or `null` if no additional pages are available.
     */
    #[JsonProperty('nextPage')]
    public ?int $nextPage;

    /**
     * @var ?int $total Total number of subscriptions matching the filter. Only returned when the request included query parameters.
     */
    #[JsonProperty('total')]
    public ?int $total;

    /**
     * Either a list of subscription ID strings (when the call was made
     * with no query parameters) or a list of full subscription objects
     * (when the call was made with one or more filter parameters).
     *
     * @var ?array<(
     *    string
     *   |GetASubscriptionResponse
     * )> $subscriptions
     */
    #[JsonProperty('subscriptions'), ArrayType([new Union('string', GetASubscriptionResponse::class)])]
    public ?array $subscriptions;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   page?: ?int,
     *   limit?: ?int,
     *   nextPage?: ?int,
     *   total?: ?int,
     *   subscriptions?: ?array<(
     *    string
     *   |GetASubscriptionResponse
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
        $this->subscriptions = $values['subscriptions'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
