<?php

namespace DFS\Events;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Events\Requests\ListProcessedEventsRequest;
use DFS\Types\GetEventsResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonSerializer;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Events\Requests\ListUnprocessedEventsRequest;
use DFS\Types\GetEventsResponseUnprocessed;
use DFS\Events\Requests\UpdateasingleeventRequest;
use DFS\Types\EventsUpdateResponse;

class EventsClient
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
     * Returns a list of processed events within a specific time range.
     *
     * Example:
     * ```php
     * $client->events->listProcessed(
     *     new ListProcessedEventsRequest([
     *         'begin' => new DateTime('2025-01-01'),
     *         'end' => new DateTime('2025-01-31'),
     *     ]),
     * );
     * ```
     *
     * @param ListProcessedEventsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetEventsResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function listProcessed(ListProcessedEventsRequest $request = new ListProcessedEventsRequest(), ?array $options = null): ?GetEventsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->days != null) {
            $query['days'] = $request->days;
        }
        if ($request->begin != null) {
            $query['begin'] = JsonSerializer::serializeDate($request->begin);
        }
        if ($request->end != null) {
            $query['end'] = JsonSerializer::serializeDate($request->end);
        }
        if ($request->webhook != null) {
            $query['webhook'] = $request->webhook;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "events/processed",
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
                return GetEventsResponse::fromJson($json);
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
     * Returns a list of unprocessed events within a specific time range.
     *
     * After you retrieve a missed event, you can mark it as processed by posting to the `/events` endpoint.
     *
     * Example:
     * ```php
     * $client->events->listUnprocessed(
     *     new ListUnprocessedEventsRequest([
     *         'begin' => new DateTime('2025-01-01'),
     *         'end' => new DateTime('2025-01-31'),
     *     ]),
     * );
     * ```
     *
     * @param ListUnprocessedEventsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetEventsResponseUnprocessed
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function listUnprocessed(ListUnprocessedEventsRequest $request = new ListUnprocessedEventsRequest(), ?array $options = null): ?GetEventsResponseUnprocessed
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->days != null) {
            $query['days'] = $request->days;
        }
        if ($request->begin != null) {
            $query['begin'] = JsonSerializer::serializeDate($request->begin);
        }
        if ($request->end != null) {
            $query['end'] = JsonSerializer::serializeDate($request->end);
        }
        if ($request->webhook != null) {
            $query['webhook'] = $request->webhook;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "events/unprocessed",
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
                return GetEventsResponseUnprocessed::fromJson($json);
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
     * Marks an event with the given `event_id` as either **processed** or **unprocessed**.
     *
     * Example:
     * ```php
     * $client->events->update(
     *     'ABCDEFGHIJK1LMNOPQR2STUV3WXYZAB',
     *     new UpdateasingleeventRequest([
     *         'processed' => true,
     *     ]),
     * );
     * ```
     *
     * @param string $eventId The unique identifier for the event.
     * @param UpdateasingleeventRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EventsUpdateResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function update(string $eventId, UpdateasingleeventRequest $request, ?array $options = null): ?EventsUpdateResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "events/{$eventId}",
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
                return EventsUpdateResponse::fromJson($json);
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
