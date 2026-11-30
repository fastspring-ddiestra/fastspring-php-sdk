<?php

namespace DFS\Accounts\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Accounts\Types\ListAccountsRequestSubscriptions;

class ListAccountsRequest extends JsonSerializableType
{
    /**
     * @var ?string $email Only return accounts with the given email address.
     */
    public ?string $email;

    /**
     * @var ?string $custom Only return accounts with the given custom lookup key.
     */
    public ?string $custom;

    /**
     * @var ?string $global Only return accounts with the given global lookup key.
     */
    public ?string $global;

    /**
     * @var ?string $orderId Only return accounts with the given order ID.
     */
    public ?string $orderId;

    /**
     * @var ?string $orderReference Only return accounts with the given order reference.
     */
    public ?string $orderReference;

    /**
     * @var ?string $subscriptionId Only return accounts with the given subscription ID.
     */
    public ?string $subscriptionId;

    /**
     * @var ?string $products Only return accounts with the given product ID.
     */
    public ?string $products;

    /**
     * @var ?value-of<ListAccountsRequestSubscriptions> $subscriptions Only return accounts with subscriptions in the corresponding state.
     */
    public ?string $subscriptions;

    /**
     * @var ?string $refunds Only return accounts that include refunds. You can only pass the value 'true' for this parameter.
     */
    public ?string $refunds;

    /**
     * @var ?float $limit A limit on the number of objects to be returned per page (default limit is 50).
     */
    public ?float $limit;

    /**
     * @var ?float $page Specify which page of results should be returned.
     */
    public ?float $page;

    /**
     * @param array{
     *   email?: ?string,
     *   custom?: ?string,
     *   global?: ?string,
     *   orderId?: ?string,
     *   orderReference?: ?string,
     *   subscriptionId?: ?string,
     *   products?: ?string,
     *   subscriptions?: ?value-of<ListAccountsRequestSubscriptions>,
     *   refunds?: ?string,
     *   limit?: ?float,
     *   page?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->email = $values['email'] ?? null;
        $this->custom = $values['custom'] ?? null;
        $this->global = $values['global'] ?? null;
        $this->orderId = $values['orderId'] ?? null;
        $this->orderReference = $values['orderReference'] ?? null;
        $this->subscriptionId = $values['subscriptionId'] ?? null;
        $this->products = $values['products'] ?? null;
        $this->subscriptions = $values['subscriptions'] ?? null;
        $this->refunds = $values['refunds'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->page = $values['page'] ?? null;
    }
}
