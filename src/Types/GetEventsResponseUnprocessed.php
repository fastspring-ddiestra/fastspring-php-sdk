<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class GetEventsResponseUnprocessed extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed by the API.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?int $page Current page of results, if pagination is used.
     */
    #[JsonProperty('page')]
    public ?int $page;

    /**
     * @var ?int $limit Maximum number of results per page, if pagination is used.
     */
    #[JsonProperty('limit')]
    public ?int $limit;

    /**
     * @var ?int $nextPage The next page number of results returned.
     */
    #[JsonProperty('nextPage')]
    public ?int $nextPage;

    /**
     * @var ?int $total Total number of events returned in the response.
     */
    #[JsonProperty('total')]
    public ?int $total;

    /**
     * @var ?array<GetEventsResponseUnprocessedEventsItem> $events List of events returned by the API.
     */
    #[JsonProperty('events'), ArrayType([GetEventsResponseUnprocessedEventsItem::class])]
    public ?array $events;

    /**
     * @var ?array<GetEventsResponseUnprocessedDataItem> $data Detailed data related to each event, repeating the structure of the 'events' object.
     */
    #[JsonProperty('data'), ArrayType([GetEventsResponseUnprocessedDataItem::class])]
    public ?array $data;

    /**
     * @var ?bool $more Indicates if there are more results available. The response will return up to 25 unique events. If there are more than 25 results, the return contains a "more" attribute.
     */
    #[JsonProperty('more')]
    public ?bool $more;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   page?: ?int,
     *   limit?: ?int,
     *   nextPage?: ?int,
     *   total?: ?int,
     *   events?: ?array<GetEventsResponseUnprocessedEventsItem>,
     *   data?: ?array<GetEventsResponseUnprocessedDataItem>,
     *   more?: ?bool,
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
        $this->events = $values['events'] ?? null;
        $this->data = $values['data'] ?? null;
        $this->more = $values['more'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
