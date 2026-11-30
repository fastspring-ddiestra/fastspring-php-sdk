<?php

namespace DFS\Returns;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Returns\Requests\PostReturnsRequest;
use DFS\Types\PostReturnsResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Types\GetReturnsResponse;

class ReturnsClient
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
     * Creates an order return request for full, partial, or combined refunds and returns processing details for each requested return.
     *
     * Use the **Examples** dropdown in the **Try It!** panel to select a request body:
     *
     *
     *
     *   | Example           | Description                                                                                         |
     *   |-------------------|-----------------------------------------------------------------------------------------------------|
     *   | **Full return**   | Submits a full refund for the specified order, returning 100% of its value without item‑level details. |
     *   | **Partial return**| Issues a partial refund for the specified order, refunding only the listed items and amounts.       |
     *   | **Combined return**| Mixes modes: one order is fully refunded, while another gets a partial refund on specified items.  |
     *
     * Example:
     * ```php
     * $client->returns->create(
     *     new PostReturnsRequest([
     *         'returns' => [
     *             new PostReturnsRequestReturnsItem([
     *                 'order' => 'abCdE1FGH2Hij3KLMnOpqR',
     *                 'reason' => PostReturnsRequestReturnsItemReason::DuplicateOrder->value,
     *                 'note' => 'As requested by customer',
     *                 'notification' => PostReturnsRequestReturnsItemNotification::Original->value,
     *                 'refundType' => PostReturnsRequestReturnsItemRefundType::Full->value,
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param PostReturnsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PostReturnsResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function create(PostReturnsRequest $request, ?array $options = null): ?PostReturnsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "returns",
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
                return PostReturnsResponse::fromJson($json);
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
     * Retrieves the details of one or more returns.
     *
     * Example:
     * ```php
     * $client->returns->retrieve(
     *     'aBCDE12fGH3iJkL4mNOpqr',
     * );
     * ```
     *
     * @param string $returnId Unique identifier to reference a specific return.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetReturnsResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $returnId, ?array $options = null): ?GetReturnsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "returns/{$returnId}",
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
                return GetReturnsResponse::fromJson($json);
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
