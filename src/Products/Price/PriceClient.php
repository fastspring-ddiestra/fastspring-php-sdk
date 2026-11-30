<?php

namespace DFS\Products\Price;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Products\Price\Requests\ListPriceRequest;
use DFS\Types\GetAllProductPriceSuccessResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Products\Price\Requests\RetrievePriceRequest;
use DFS\Types\GetProductPriceSuccessResponse;

class PriceClient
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
     * Returns all prices for all products, including product discount details.
     *
     * Example:
     * ```php
     * $client->products->price->list(
     *     new ListPriceRequest([
     *         'country' => 'US',
     *         'currency' => 'USD',
     *     ]),
     * );
     * ```
     *
     * @param ListPriceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetAllProductPriceSuccessResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function list(ListPriceRequest $request = new ListPriceRequest(), ?array $options = null): ?GetAllProductPriceSuccessResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->country != null) {
            $query['country'] = $request->country;
        }
        if ($request->currency != null) {
            $query['currency'] = $request->currency;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->page != null) {
            $query['page'] = $request->page;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "products/price",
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
                return GetAllProductPriceSuccessResponse::fromJson($json);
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
     * Retrieves prices for a specific product with the given `product_path`, including product discount details.
     *
     * Example:
     * ```php
     * $client->products->price->retrieve(
     *     'basic-laptop',
     *     new RetrievePriceRequest([
     *         'country' => 'US',
     *         'currency' => 'USD',
     *     ]),
     * );
     * ```
     *
     * @param string $productPath Unique identifier to reference a specific product, also known as the product path ID.
     * @param RetrievePriceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetProductPriceSuccessResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $productPath, RetrievePriceRequest $request = new RetrievePriceRequest(), ?array $options = null): ?GetProductPriceSuccessResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->country != null) {
            $query['country'] = $request->country;
        }
        if ($request->currency != null) {
            $query['currency'] = $request->currency;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "products/price/{$productPath}",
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
                return GetProductPriceSuccessResponse::fromJson($json);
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
