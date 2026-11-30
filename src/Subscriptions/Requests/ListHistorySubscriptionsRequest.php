<?php

namespace DFS\Subscriptions\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Subscriptions\Types\ListHistorySubscriptionsRequestScope;
use DFS\Subscriptions\Types\ListHistorySubscriptionsRequestOrder;

class ListHistorySubscriptionsRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<ListHistorySubscriptionsRequestScope> $scope Specify the item type to filter results. Valid values include `base_plan` and `add_on`.
     */
    public ?string $scope;

    /**
     * @var ?value-of<ListHistorySubscriptionsRequestOrder> $order Specify the sort order of the results. Valid values include `increasing` and `decreasing`. The default value is `decreasing`.
     */
    public ?string $order;

    /**
     * @param array{
     *   scope?: ?value-of<ListHistorySubscriptionsRequestScope>,
     *   order?: ?value-of<ListHistorySubscriptionsRequestOrder>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->scope = $values['scope'] ?? null;
        $this->order = $values['order'] ?? null;
    }
}
