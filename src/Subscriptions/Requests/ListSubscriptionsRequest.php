<?php

namespace DFS\Subscriptions\Requests;

use DFS\Core\Json\JsonSerializableType;
use DateTime;
use DFS\Subscriptions\Types\ListSubscriptionsRequestEvent;
use DFS\Subscriptions\Types\ListSubscriptionsRequestScope;
use DFS\Subscriptions\Types\ListSubscriptionsRequestStatus;

class ListSubscriptionsRequest extends JsonSerializableType
{
    /**
     * @var ?string $accountId Filter subscriptions by the associated account ID.
     */
    public ?string $accountId;

    /**
     * @var ?DateTime $begin Specify the beginning of a date range in yyyy-mm-dd format.
     */
    public ?DateTime $begin;

    /**
     * @var ?DateTime $end Specify the end of a date range in yyyy-mm-dd format.
     */
    public ?DateTime $end;

    /**
     * Specify the event type to filter results. Valid values include `canceled`, `charged`, `created`, `deactivated`, `trialended`, or `trialstarted`.
     *
     * Must be used with the `begin` and `end` parameters.
     *
     * @var ?value-of<ListSubscriptionsRequestEvent> $event
     */
    public ?string $event;

    /**
     * @var ?string $products Filter subscriptions by specific product IDs.
     */
    public ?string $products;

    /**
     * @var ?value-of<ListSubscriptionsRequestScope> $scope Specify the scope to filter by `test` or `live` subscriptions. If not provided, both live and test subscriptions are returned by default.
     */
    public ?string $scope;

    /**
     * @var ?value-of<ListSubscriptionsRequestStatus> $status Specify the subscription status to filter results. Valid values include `active`, `canceled`, `deactivated`, `overdue`, or `trial`.
     */
    public ?string $status;

    /**
     * @var ?int $page Specify the page number of results to retrieve. Defaults to 1 if not provided.
     */
    public ?int $page;

    /**
     * @var ?int $limit Specify the maximum number of results per page. Defaults to 50 if not provided.
     */
    public ?int $limit;

    /**
     * @param array{
     *   accountId?: ?string,
     *   begin?: ?DateTime,
     *   end?: ?DateTime,
     *   event?: ?value-of<ListSubscriptionsRequestEvent>,
     *   products?: ?string,
     *   scope?: ?value-of<ListSubscriptionsRequestScope>,
     *   status?: ?value-of<ListSubscriptionsRequestStatus>,
     *   page?: ?int,
     *   limit?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->accountId = $values['accountId'] ?? null;
        $this->begin = $values['begin'] ?? null;
        $this->end = $values['end'] ?? null;
        $this->event = $values['event'] ?? null;
        $this->products = $values['products'] ?? null;
        $this->scope = $values['scope'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->page = $values['page'] ?? null;
        $this->limit = $values['limit'] ?? null;
    }
}
