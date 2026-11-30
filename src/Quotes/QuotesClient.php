<?php

namespace DFS\Quotes;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Quotes\Requests\ListQuotesRequest;
use DFS\Types\ListAllQuotesResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Quotes\Requests\CreateQuoteRequest;
use DFS\Types\Quote;
use DFS\Quotes\Requests\UpdateQuoteRequest;

class QuotesClient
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
     * Returns a list of your quotes.
     *
     * Example:
     * ```php
     * $client->quotes->list(
     *     new ListQuotesRequest([
     *         'createdEmail' => 'jane.doe@example.com',
     *         'onlyQuoteId' => true,
     *     ]),
     * );
     * ```
     *
     * @param ListQuotesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListAllQuotesResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function list(ListQuotesRequest $request = new ListQuotesRequest(), ?array $options = null): ?ListAllQuotesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->createdEmail != null) {
            $query['createdEmail'] = $request->createdEmail;
        }
        if ($request->onlyQuoteId != null) {
            $query['onlyQuoteId'] = $request->onlyQuoteId;
        }
        if ($request->statuses != null) {
            $query['statuses'] = $request->statuses;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "quotes",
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
                return ListAllQuotesResponse::fromJson($json);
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
     * Creates a new quote with an open status.
     *
     * Example:
     * ```php
     * $client->quotes->create(
     *     new CreateQuoteRequest([
     *         'items' => [
     *             new CreateQuoteRequestItemsItem([
     *                 'product' => 'add-on-subscription',
     *             ]),
     *         ],
     *         'name' => 'Name of the quote',
     *         'recipient' => new CreateQuoteRequestRecipient([
     *             'email' => 'jane.doe@example.com',
     *             'first' => 'Jane',
     *             'last' => 'Doe',
     *         ]),
     *         'recipientAddress' => new CreateQuoteRequestRecipientAddress([
     *             'country' => 'US',
     *             'postalCode' => '12345',
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param CreateQuoteRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Quote
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function create(CreateQuoteRequest $request, ?array $options = null): ?Quote
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "quotes",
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
                return Quote::fromJson($json);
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
     * Retrieves the details of an existing quote with the given `quote_id`.
     *
     * Example:
     * ```php
     * $client->quotes->retrieve(
     *     'AB1CD23EFG45H6IJKLMNOPQ78R9S',
     * );
     * ```
     *
     * @param string $quoteId A unique identifier for the quote.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Quote
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $quoteId, ?array $options = null): ?Quote
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "quotes/{$quoteId}",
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
                return Quote::fromJson($json);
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
     * Updates an existing quote with the given `quote_id` by setting the values of the request body passed. Any properties not provided will be left unchanged.
     *
     * Example:
     * ```php
     * $client->quotes->update(
     *     'AB1CD23EFG45H6IJKLMNOPQ78R9S',
     *     new UpdateQuoteRequest([
     *         'currency' => 'USD',
     *         'expirationDateDays' => 30,
     *         'fulfillmentTerm' => UpdateQuoteRequestFulfillmentTerm::OnPayment->value,
     *         'items' => [
     *             new UpdateQuoteRequestItemsItem([
     *                 'product' => 'add-on-subscription',
     *             ]),
     *         ],
     *         'name' => 'Name of the quote',
     *         'recipient' => new UpdateQuoteRequestRecipient([
     *             'email' => 'jane.doe@example.com',
     *             'first' => 'Jane',
     *             'last' => 'Doe',
     *         ]),
     *         'recipientAddress' => new UpdateQuoteRequestRecipientAddress([
     *             'country' => 'US',
     *             'postalCode' => '12345',
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $quoteId A unique identifier for the quote.
     * @param UpdateQuoteRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Quote
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function update(string $quoteId, UpdateQuoteRequest $request, ?array $options = null): ?Quote
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "quotes/{$quoteId}",
                    method: HttpMethod::PUT,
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
                return Quote::fromJson($json);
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
     * Cancels a quote with the given `quote_id` and sets the status to `CANCELED`. Once canceled, the quote link is no longer available.
     *
     * Example:
     * ```php
     * $client->quotes->cancel(
     *     'AB1CD23EFG45H6IJKLMNOPQ78R9S',
     * );
     * ```
     *
     * @param string $quoteId A unique identifier for the quote.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Quote
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function cancel(string $quoteId, ?array $options = null): ?Quote
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "quotes/{$quoteId}/cancel",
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
                return Quote::fromJson($json);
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
