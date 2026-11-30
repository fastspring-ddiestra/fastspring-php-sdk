<?php

namespace DFS\Orders\Requests;

use DFS\Core\Json\JsonSerializableType;
use DateTime;
use DFS\Orders\Types\ListOrdersRequestScope;
use DFS\Orders\Types\ListOrdersRequestStatus;

class ListOrdersRequest extends JsonSerializableType
{
    /**
     * @var ?DateTime $begin Filters results to include transactions after the specified begin date (in YYYY-MM-DD format). Must be at least one day before the specified end date.
     */
    public ?DateTime $begin;

    /**
     * @var ?int $days Filters results to include transactions within a certain time frame.
     */
    public ?int $days;

    /**
     * @var ?DateTime $end Filters results to include transactions before the specified end date (in YYYY-MM-DD format).
     */
    public ?DateTime $end;

    /**
     * @var ?int $limit Limits the number of order records returned per page (default is 50 records).
     */
    public ?int $limit;

    /**
     * @var ?int $page Specifies the page number of results to be returned; used together with limit to control pagination.
     */
    public ?int $page;

    /**
     * @var ?string $products Filters results to include only transactions involving the specified product path(s).
     */
    public ?string $products;

    /**
     * Filters results to include or exclude subscription rebill transactions.
     *
     * If `true`, the results will include subscription rebill transactions.
     *
     * If `false`, the results will exclude subscription rebill transactions.
     *
     * @var ?bool $rebill
     */
    public ?bool $rebill;

    /**
     * @var ?bool $returns Filters results to include orders with or without returns; response includes returns array with return IDs where applicable.
     */
    public ?bool $returns;

    /**
     * @var ?value-of<ListOrdersRequestScope> $scope Filters results to include live transactions, test transactions, or both.
     */
    public ?string $scope;

    /**
     * Filters results by transaction status.
     *
     * `completed` = successful orders
     *
     * `canceled` = declined orders
     *
     * `failed` = transaction failed to complete
     *
     * @var ?value-of<ListOrdersRequestStatus> $status
     */
    public ?string $status;

    /**
     * @param array{
     *   begin?: ?DateTime,
     *   days?: ?int,
     *   end?: ?DateTime,
     *   limit?: ?int,
     *   page?: ?int,
     *   products?: ?string,
     *   rebill?: ?bool,
     *   returns?: ?bool,
     *   scope?: ?value-of<ListOrdersRequestScope>,
     *   status?: ?value-of<ListOrdersRequestStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->begin = $values['begin'] ?? null;
        $this->days = $values['days'] ?? null;
        $this->end = $values['end'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->page = $values['page'] ?? null;
        $this->products = $values['products'] ?? null;
        $this->rebill = $values['rebill'] ?? null;
        $this->returns = $values['returns'] ?? null;
        $this->scope = $values['scope'] ?? null;
        $this->status = $values['status'] ?? null;
    }
}
