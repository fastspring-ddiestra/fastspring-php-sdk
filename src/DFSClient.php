<?php

namespace DFS;

use DFS\Accounts\AccountsClient;
use DFS\Coupons\CouponsClient;
use DFS\Events\EventsClient;
use DFS\Invoices\InvoicesClient;
use DFS\Orders\OrdersClient;
use DFS\Products\ProductsClient;
use DFS\Quotes\QuotesClient;
use DFS\Returns\ReturnsClient;
use DFS\Subscriptions\SubscriptionsClient;
use DFS\Webhooks\WebhooksClient;
use DFS\Data\DataClient;
use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use Exception;

class DFSClient
{
    /**
     * @var AccountsClient $accounts
     */
    public AccountsClient $accounts;

    /**
     * @var CouponsClient $coupons
     */
    public CouponsClient $coupons;

    /**
     * @var EventsClient $events
     */
    public EventsClient $events;

    /**
     * @var InvoicesClient $invoices
     */
    public InvoicesClient $invoices;

    /**
     * @var OrdersClient $orders
     */
    public OrdersClient $orders;

    /**
     * @var ProductsClient $products
     */
    public ProductsClient $products;

    /**
     * @var QuotesClient $quotes
     */
    public QuotesClient $quotes;

    /**
     * @var ReturnsClient $returns
     */
    public ReturnsClient $returns;

    /**
     * @var SubscriptionsClient $subscriptions
     */
    public SubscriptionsClient $subscriptions;

    /**
     * @var WebhooksClient $webhooks
     */
    public WebhooksClient $webhooks;

    /**
     * @var DataClient $data
     */
    public DataClient $data;

    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param ?string $username The username to use for authentication.
     * @param ?string $password The password to use for authentication.
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        ?string $username = null,
        ?string $password = null,
        ?array $options = null,
    ) {
        $username ??= $this->getFromEnvOrThrow('FASTSPRING_USERNAME', 'Please pass in username or set the environment variable FASTSPRING_USERNAME.');
        $password ??= $this->getFromEnvOrThrow('FASTSPRING_PASSWORD', 'Please pass in password or set the environment variable FASTSPRING_PASSWORD.');
        $defaultHeaders = [
            'X-Fern-Language' => 'PHP',
            'X-Fern-SDK-Name' => 'DFS',
            'X-Fern-SDK-Version' => '2.0.0',
            'User-Agent' => 'fs-ddiestra/dfs-sdk/2.0.0',
        ];
        $defaultHeaders['Authorization'] = "Basic " . base64_encode($username . ":" . $password);

        $this->options = $options ?? [];

        $this->options['headers'] = array_merge(
            $defaultHeaders,
            $this->options['headers'] ?? [],
        );

        $this->client = new RawClient(
            options: $this->options,
        );

        $this->accounts = new AccountsClient($this->client, $this->options);
        $this->coupons = new CouponsClient($this->client, $this->options);
        $this->events = new EventsClient($this->client, $this->options);
        $this->invoices = new InvoicesClient($this->client, $this->options);
        $this->orders = new OrdersClient($this->client, $this->options);
        $this->products = new ProductsClient($this->client, $this->options);
        $this->quotes = new QuotesClient($this->client, $this->options);
        $this->returns = new ReturnsClient($this->client, $this->options);
        $this->subscriptions = new SubscriptionsClient($this->client, $this->options);
        $this->webhooks = new WebhooksClient($this->client, $this->options);
        $this->data = new DataClient($this->client, $this->options);
    }

    /**
     * @param string $env
     * @param string $message
     * @return string
     */
    private function getFromEnvOrThrow(string $env, string $message): string
    {
        $value = getenv($env);
        return $value ? (string) $value : throw new Exception($message);
    }
}
