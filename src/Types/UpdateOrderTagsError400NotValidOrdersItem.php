<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateOrderTagsError400NotValidOrdersItem extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $order The unique order identifier.
     */
    #[JsonProperty('order')]
    public ?string $order;

    /**
     * @var ?string $result The outcome of the API request, indicating an error.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?UpdateOrderTagsError400NotValidOrdersItemError $error
     */
    #[JsonProperty('error')]
    public ?UpdateOrderTagsError400NotValidOrdersItemError $error;

    /**
     * @param array{
     *   action?: ?string,
     *   order?: ?string,
     *   result?: ?string,
     *   error?: ?UpdateOrderTagsError400NotValidOrdersItemError,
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
