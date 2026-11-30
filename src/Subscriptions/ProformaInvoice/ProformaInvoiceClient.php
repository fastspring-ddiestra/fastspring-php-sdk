<?php

namespace DFS\Subscriptions\ProformaInvoice;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Subscriptions\ProformaInvoice\Requests\CreateProformaInvoiceRequest;
use DFS\Types\ProformaCreateInvoiceResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Subscriptions\ProformaInvoice\Requests\RetrieveProformaInvoiceRequest;
use DFS\Types\ProformaInvoiceResponse;

class ProformaInvoiceClient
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
     * Creates a new proforma invoice that reflects changes you want to make to a subscription.
     *
     * Example:
     * ```php
     * $client->subscriptions->proformaInvoice->create(
     *     new CreateProformaInvoiceRequest([
     *         'subscription' => '1abc2DE_FGhIjKLm3NoPQR',
     *         'product' => 'subscription1monthly',
     *         'prorate' => false,
     *         'quantity' => 2,
     *     ]),
     * );
     * ```
     *
     * @param CreateProformaInvoiceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProformaCreateInvoiceResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function create(CreateProformaInvoiceRequest $request, ?array $options = null): ?ProformaCreateInvoiceResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/proformaInvoice",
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
                return ProformaCreateInvoiceResponse::fromJson($json);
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
     * Retrieves a proforma invoice for the given `subscription_id`.
     *
     * The invoice FastSpring returns provides an estimate of charges for the upcoming billing period, without taking into account any proposed changes to the plan.
     *
     * Example:
     * ```php
     * $client->subscriptions->proformaInvoice->retrieve(
     *     '1abc2DE_FGhIjKLm3NoPQR',
     *     new RetrieveProformaInvoiceRequest([]),
     * );
     * ```
     *
     * @param string $subscriptionId Unique identifier for the subscription.
     * @param RetrieveProformaInvoiceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProformaInvoiceResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $subscriptionId, RetrieveProformaInvoiceRequest $request = new RetrieveProformaInvoiceRequest(), ?array $options = null): ?ProformaInvoiceResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->lang != null) {
            $query['lang'] = $request->lang;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "subscriptions/proformaInvoice/{$subscriptionId}",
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
                return ProformaInvoiceResponse::fromJson($json);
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
