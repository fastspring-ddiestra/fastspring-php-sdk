<?php

namespace DFS\Subscriptions\CancelSurvey\Response\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class QueryResponseRequestSorting extends JsonSerializableType
{
    /**
     * Field to sort by. Options include:
     * - `creationTime`: Time the survey was submitted
     * - `reasonId`: Cancel reason ID
     *
     * @var ?value-of<QueryResponseRequestSortingField> $field
     */
    #[JsonProperty('field')]
    public ?string $field;

    /**
     * @var ?value-of<QueryResponseRequestSortingOrder> $order Sort direction.
     */
    #[JsonProperty('order')]
    public ?string $order;

    /**
     * @param array{
     *   field?: ?value-of<QueryResponseRequestSortingField>,
     *   order?: ?value-of<QueryResponseRequestSortingOrder>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->field = $values['field'] ?? null;
        $this->order = $values['order'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
