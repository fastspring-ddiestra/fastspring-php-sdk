<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetOrdersByIdErrorOrdersItem extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed by the API on the order.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $order Unique identifier for the order.
     */
    #[JsonProperty('order')]
    public ?string $order;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?GetOrdersByIdErrorOrdersItemError $error Details of any errors encountered during the API call.
     */
    #[JsonProperty('error')]
    public ?GetOrdersByIdErrorOrdersItemError $error;

    /**
     * @param array{
     *   action?: ?string,
     *   order?: ?string,
     *   result?: ?string,
     *   error?: ?GetOrdersByIdErrorOrdersItemError,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->order = $values['order'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
