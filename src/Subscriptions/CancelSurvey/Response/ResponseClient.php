<?php

namespace DFS\Subscriptions\CancelSurvey\Response;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Subscriptions\CancelSurvey\Response\Requests\CreateResponseRequest;
use DFS\Subscriptions\CancelSurvey\Response\Types\CreateResponseResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Subscriptions\CancelSurvey\Response\Requests\QueryResponseRequest;
use DFS\Subscriptions\CancelSurvey\Response\Types\QueryResponseResponse;

class ResponseClient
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
     * Creates or updates a cancel survey for a subscription.
     *
     * Either `reasonId` or `reasonName` can be provided, but `reasonId` takes precedence.
     *
     * Example:
     * ```php
     * $client->subscriptions->cancelSurvey->response->create(
     *     new CreateResponseRequest([
     *         'subscription' => 'aBCDE12fGH3iJkL4mNOpqr',
     *         'cancelSurvey' => new CreateResponseRequestCancelSurvey([
     *             'reasonId' => CreateResponseRequestCancelSurveyReasonId::One->value,
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param CreateResponseRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateResponseResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function create(CreateResponseRequest $request, ?array $options = null): ?CreateResponseResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/cancelSurvey/response",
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
                return CreateResponseResponse::fromJson($json);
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
     * Returns a paginated list of cancel survey responses submitted within a specific date range.
     *
     * Results can be filtered by `startDate`, `endDate`, and optionally by `productPath`.
     *
     * Supports sorting by `creationTime` or `reasonId`, in ascending or descending order.
     *
     * Example:
     * ```php
     * $client->subscriptions->cancelSurvey->response->query(
     *     new QueryResponseRequest([
     *         'startDate' => new DateTime('2025-01-01T00:00:00Z'),
     *         'endDate' => new DateTime('2026-01-31T23:59:59Z'),
     *         'pagination' => new QueryResponseRequestPagination([
     *             'limit' => 30,
     *             'offset' => 0,
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param QueryResponseRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?QueryResponseResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function query(QueryResponseRequest $request, ?array $options = null): ?QueryResponseResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/cancelSurvey/response/query",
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
                return QueryResponseResponse::fromJson($json);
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
