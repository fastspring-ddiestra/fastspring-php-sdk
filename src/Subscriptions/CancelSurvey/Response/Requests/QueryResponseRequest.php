<?php

namespace DFS\Subscriptions\CancelSurvey\Response\Requests;

use DFS\Core\Json\JsonSerializableType;
use DateTime;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\Date;
use DFS\Subscriptions\CancelSurvey\Response\Types\QueryResponseRequestPagination;
use DFS\Subscriptions\CancelSurvey\Response\Types\QueryResponseRequestSorting;

class QueryResponseRequest extends JsonSerializableType
{
    /**
     * @var DateTime $startDate Start of the query window (ISO 8601 format).
     */
    #[JsonProperty('startDate'), Date(Date::TYPE_DATETIME)]
    public DateTime $startDate;

    /**
     * @var DateTime $endDate End of the query window (ISO 8601 format).
     */
    #[JsonProperty('endDate'), Date(Date::TYPE_DATETIME)]
    public DateTime $endDate;

    /**
     * @var ?string $productPath Optional filter to limit results to a specific product.
     */
    #[JsonProperty('productPath')]
    public ?string $productPath;

    /**
     * @var QueryResponseRequestPagination $pagination
     */
    #[JsonProperty('pagination')]
    public QueryResponseRequestPagination $pagination;

    /**
     * @var ?QueryResponseRequestSorting $sorting
     */
    #[JsonProperty('sorting')]
    public ?QueryResponseRequestSorting $sorting;

    /**
     * @param array{
     *   startDate: DateTime,
     *   endDate: DateTime,
     *   pagination: QueryResponseRequestPagination,
     *   productPath?: ?string,
     *   sorting?: ?QueryResponseRequestSorting,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->startDate = $values['startDate'];
        $this->endDate = $values['endDate'];
        $this->productPath = $values['productPath'] ?? null;
        $this->pagination = $values['pagination'];
        $this->sorting = $values['sorting'] ?? null;
    }
}
