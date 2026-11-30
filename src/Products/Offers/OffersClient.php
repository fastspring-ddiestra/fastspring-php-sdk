<?php

namespace DFS\Products\Offers;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Products\Offers\Requests\RetrieveOffersRequest;
use DFS\Types\GetAllOffersforProductByOfferTypeSuccessResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Products\Offers\Requests\CreateorupdateProductOffersRequest;
use DFS\Types\ProductOffersResponses;

class OffersClient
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
     * Retrieves product offers based on a specific `product_path` and offer type.
     *
     * Example:
     * ```php
     * $client->products->offers->retrieve(
     *     'basic-laptop',
     *     new RetrieveOffersRequest([]),
     * );
     * ```
     *
     * @param string $productPath Unique identifier to reference a specific product, also known as the product path ID.
     * @param RetrieveOffersRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetAllOffersforProductByOfferTypeSuccessResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $productPath, RetrieveOffersRequest $request = new RetrieveOffersRequest(), ?array $options = null): ?GetAllOffersforProductByOfferTypeSuccessResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->type != null) {
            $query['type'] = $request->type;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "products/offers/{$productPath}",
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
                return GetAllOffersforProductByOfferTypeSuccessResponse::fromJson($json);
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
     * Creates product offers or updates existing product offers.
     *
     * You can configure product offers to enhance the customer shopping experience by suggesting complementary or alternative products.
     *
     * Example:
     * ```php
     * $client->products->offers->createOrUpdate(
     *     'premium-laptop',
     *     new CreateorupdateProductOffersRequest([
     *         'products' => [
     *             new CreateorupdateProductOffersRequestProductsItem([
     *                 'product' => 'premium-keyboard',
     *                 'offers' => [
     *                     new CreateorupdateProductOffersRequestProductsItemOffersItem([
     *                         'type' => CreateorupdateProductOffersRequestProductsItemOffersItemType::CrossSell->value,
     *                         'display' => new CreateorupdateProductOffersRequestProductsItemOffersItemDisplay([
     *                             'en' => 'Discover our complementary products to maximize your results.',
     *                         ]),
     *                         'items' => [
     *                             'wireless-mouse',
     *                             'keyboard-cover',
     *                         ],
     *                     ]),
     *                     new CreateorupdateProductOffersRequestProductsItemOffersItem([
     *                         'type' => CreateorupdateProductOffersRequestProductsItemOffersItemType::Addon->value,
     *                         'display' => new CreateorupdateProductOffersRequestProductsItemOffersItemDisplay([
     *                             'en' => 'Enhance your experience with additional features.',
     *                         ]),
     *                         'items' => [
     *                             'extra-storage',
     *                         ],
     *                     ]),
     *                     new CreateorupdateProductOffersRequestProductsItemOffersItem([
     *                         'type' => CreateorupdateProductOffersRequestProductsItemOffersItemType::Upsell->value,
     *                         'display' => new CreateorupdateProductOffersRequestProductsItemOffersItemDisplay([
     *                             'en' => 'Upgrade to the premium version for more features.',
     *                         ]),
     *                         'items' => [
     *                             'premium-laptop',
     *                         ],
     *                     ]),
     *                     new CreateorupdateProductOffersRequestProductsItemOffersItem([
     *                         'type' => CreateorupdateProductOffersRequestProductsItemOffersItemType::Downsell->value,
     *                         'display' => new CreateorupdateProductOffersRequestProductsItemOffersItemDisplay([
     *                             'en' => 'Switch to a more affordable version of the product.',
     *                         ]),
     *                         'items' => [
     *                             'basic-laptop',
     *                         ],
     *                     ]),
     *                 ],
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $productPath Unique identifier to reference a specific product, also known as the product path ID.
     * @param CreateorupdateProductOffersRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProductOffersResponses
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function createOrUpdate(string $productPath, CreateorupdateProductOffersRequest $request = new CreateorupdateProductOffersRequest(), ?array $options = null): ?ProductOffersResponses
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "products/offers/{$productPath}",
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
                return ProductOffersResponses::fromJson($json);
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
