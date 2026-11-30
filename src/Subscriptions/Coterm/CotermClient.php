<?php

namespace DFS\Subscriptions\Coterm;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Subscriptions\Coterm\Requests\CreateCoTermGroupRequest;
use DFS\Types\CoTermCreateResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Types\CoTermDetailResponse;
use DFS\Subscriptions\Coterm\Requests\UpdateCoTermGroupRequest;
use DFS\Types\CoTermUpdateResponse;
use DFS\Types\CoTermDeleteResponse;
use DFS\Types\CoTermEstimateResponse;
use DFS\Types\CoTermExecutionResponse;

class CotermClient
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
     * Creates a new co-term group for eligible subscriptions under the same account.
     *
     * Example:
     * ```php
     * $client->subscriptions->coterm->create(
     *     new CreateCoTermGroupRequest([
     *         'accountId' => 'Mn7Op8Qr9St0Uv1Wx2Yz3A',
     *         'coTermGroup' => new CreateCoTermGroupRequestCoTermGroup([]),
     *     ]),
     * );
     * ```
     *
     * @param CreateCoTermGroupRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CoTermCreateResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function create(CreateCoTermGroupRequest $request, ?array $options = null): ?CoTermCreateResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/coterm",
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
                return CoTermCreateResponse::fromJson($json);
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
     * Retrieves details for a specific co-term group using its ID.
     *
     * Example:
     * ```php
     * $client->subscriptions->coterm->retrieve(
     *     'X_yZ1a2Bc3De4Fg5Hi6JkL',
     * );
     * ```
     *
     * @param string $cotermGroupId Unique identifier for the co-term group.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CoTermDetailResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $cotermGroupId, ?array $options = null): ?CoTermDetailResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/coterm/{$cotermGroupId}",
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
                return CoTermDetailResponse::fromJson($json);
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
     * Add or remove subscriptions from an existing co-term group.
     *
     * Use the `action` parameter to specify "ADD" or "REMOVE".
     *
     * Example:
     * ```php
     * $client->subscriptions->coterm->update(
     *     'X_yZ1a2Bc3De4Fg5Hi6JkL',
     *     new UpdateCoTermGroupRequest([
     *         'action' => UpdateCoTermGroupRequestAction::Add->value,
     *         'subscriptions' => [
     *             'Fg2Hi3Jk4Lm5No6Pq7Rs8T',
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $cotermGroupId Unique identifier for the co-term group.
     * @param UpdateCoTermGroupRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CoTermUpdateResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function update(string $cotermGroupId, UpdateCoTermGroupRequest $request, ?array $options = null): ?CoTermUpdateResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/coterm/{$cotermGroupId}",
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
                return CoTermUpdateResponse::fromJson($json);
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
     * Dissolves the co-term group.
     *
     * Subscriptions are ungrouped and their status is set to "Opted Out". This does not cancel the subscriptions, only the grouping.
     *
     * Example:
     * ```php
     * $client->subscriptions->coterm->delete(
     *     'X_yZ1a2Bc3De4Fg5Hi6JkL',
     * );
     * ```
     *
     * @param string $cotermGroupId Unique identifier for the co-term group.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CoTermDeleteResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function delete(string $cotermGroupId, ?array $options = null): ?CoTermDeleteResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/coterm/{$cotermGroupId}",
                    method: HttpMethod::DELETE,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return CoTermDeleteResponse::fromJson($json);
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
     * Calculates proration, tax, and next charge amounts for a co-term group without executing the changes.
     *
     * Example:
     * ```php
     * $client->subscriptions->coterm->estimate(
     *     'X_yZ1a2Bc3De4Fg5Hi6JkL',
     * );
     * ```
     *
     * @param string $cotermGroupId Unique identifier for the co-term group.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CoTermEstimateResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function estimate(string $cotermGroupId, ?array $options = null): ?CoTermEstimateResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/coterm/{$cotermGroupId}/estimate",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return CoTermEstimateResponse::fromJson($json);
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
     * Finalizes the co-term group and applies billing changes.
     *
     * This operation generates an Order ID and returns the new aligned billing period dates for the group.
     *
     * Example:
     * ```php
     * $client->subscriptions->coterm->execute(
     *     'X_yZ1a2Bc3De4Fg5Hi6JkL',
     * );
     * ```
     *
     * @param string $cotermGroupId Unique identifier for the co-term group.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CoTermExecutionResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function execute(string $cotermGroupId, ?array $options = null): ?CoTermExecutionResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/coterm/{$cotermGroupId}/execute",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return CoTermExecutionResponse::fromJson($json);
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
