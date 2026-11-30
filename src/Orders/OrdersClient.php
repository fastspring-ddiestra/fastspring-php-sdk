<?php

namespace DFS\Orders;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Orders\Requests\ListOrdersRequest;
use DFS\Types\GetAllOrders;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonSerializer;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Orders\Requests\UpdateOrderTagsRequest;
use DFS\Types\UpdateOrderTagsResponse;
use DFS\Types\GetOrdersById;

class OrdersClient
{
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
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
    ) {
        $this->client = $client;
        $this->options = $options ?? [];
    }

    /**
     * Returns a list of your orders by order ID.
     *
     * Example:
     * ```php
     * $client->orders->list(
     *     new ListOrdersRequest([
     *         'begin' => new DateTime('2025-01-01'),
     *         'end' => new DateTime('2025-01-31'),
     *         'products' => 'furious-falcon',
     *     ]),
     * );
     * ```
     *
     * @param ListOrdersRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetAllOrders
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function list(ListOrdersRequest $request = new ListOrdersRequest(), ?array $options = null): ?GetAllOrders
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->begin != null) {
            $query['begin'] = JsonSerializer::serializeDate($request->begin);
        }
        if ($request->days != null) {
            $query['days'] = $request->days;
        }
        if ($request->end != null) {
            $query['end'] = JsonSerializer::serializeDate($request->end);
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->page != null) {
            $query['page'] = $request->page;
        }
        if ($request->products != null) {
            $query['products'] = $request->products;
        }
        if ($request->rebill != null) {
            $query['rebill'] = $request->rebill;
        }
        if ($request->returns != null) {
            $query['returns'] = $request->returns;
        }
        if ($request->scope != null) {
            $query['scope'] = $request->scope;
        }
        if ($request->status != null) {
            $query['status'] = $request->status;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "orders",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GetAllOrders::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Updates order tags and attributes.
     *
     * Active subscriptions with these attributes will automatically update to reflect the new tags and attributes.
     *
     * Example:
     * ```php
     * $client->orders->update(
     *     new UpdateOrderTagsRequest([
     *         'orders' => [
     *             new UpdateOrderTagsRequestOrdersItem([
     *                 'order' => 'abcDEFgHiJklM1N-3OP9q',
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param UpdateOrderTagsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateOrderTagsResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function update(UpdateOrderTagsRequest $request, ?array $options = null): ?UpdateOrderTagsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "orders",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return UpdateOrderTagsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Retrieves the details of an order with the given `order_id`.
     *
     * If you specify multiple order IDs in the request, the response will return an array with each order object.
     *
     * Example:
     * ```php
     * $client->orders->retrieve(
     *     'abcDEFgHiJklM1N-3OP9q',
     * );
     * ```
     *
     * @param string $orderId Unique identifier for the order.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetOrdersById
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $orderId, ?array $options = null): ?GetOrdersById
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "orders/{$orderId}",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GetOrdersById::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new FastspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new FastspringException(message: $e->getMessage(), previous: $e);
        }
        throw new FastspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
