<?php

namespace DFS\Subscriptions\CancelSurvey\Response\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class QueryResponseRequestPagination extends JsonSerializableType
{
    /**
     * @var int $limit Max number of records to return per page.
     */
    #[JsonProperty('limit')]
    public int $limit;

    /**
     * @var int $offset Number of records to skip before returning results.
     */
    #[JsonProperty('offset')]
    public int $offset;

    /**
     * @param array{
     *   limit: int,
     *   offset: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->limit = $values['limit'];
        $this->offset = $values['offset'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
