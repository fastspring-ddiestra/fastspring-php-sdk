<?php

namespace DFS\Products;

use DFS\Products\Offers\OffersClient;
use DFS\Products\Price\PriceClient;
use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Types\GetAllProducts;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Products\Requests\CreateoneormorenewproductsRequest;
use DFS\Types\CreateProductsResponse;
use DFS\Types\UpdateProductsResponse;
use DFS\Core\Json\JsonDecoder;
use DFS\Core\Types\Union;
use DFS\Types\GetProductsByPth;
use DFS\Types\DeleteProductSuccessResponse;
use DFS\Products\Requests\TaxRequest;
use DFS\Types\TaxResponse;

class ProductsClient
{
    /**
     * @var OffersClient $offers
     */
    public OffersClient $offers;

    /**
     * @var PriceClient $price
     */
    public PriceClient $price;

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
        $this->offers = new OffersClient($this->client, $this->options);
        $this->price = new PriceClient($this->client, $this->options);
    }

    /**
     * Returns a list of all product path IDs.
     *
     * Example:
     * ```php
     * $client->products->list();
     * ```
     *
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetAllProducts
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function list(?array $options = null): ?GetAllProducts
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "products",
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
                return GetAllProducts::fromJson($json);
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
     * Creates products or updates existing products.
     *
     * If you are creating products in bulk, you can add up to 300 at a time.
     *
     * Example:
     * ```php
     * $client->products->createOrUpdate(
     *     new CreateoneormorenewproductsRequest([
     *         'products' => [
     *             new CreateoneormorenewproductsRequestProductsItem([
     *                 'product' => 'new-laptop',
     *                 'display' => new CreateoneormorenewproductsRequestProductsItemDisplay([
     *                     'en' => 'New Laptop',
     *                 ]),
     *                 'pricing' => new CreateoneormorenewproductsRequestProductsItemPricing([
     *                     'price' => new CreateoneormorenewproductsRequestProductsItemPricingPrice([
     *                         'usd' => 444.99,
     *                         'eur' => 899.99,
     *                     ]),
     *                     'trial' => 14,
     *                     'interval' => CreateoneormorenewproductsRequestProductsItemPricingInterval::Month->value,
     *                     'intervalLength' => 1,
     *                     'quantityBehavior' => CreateoneormorenewproductsRequestProductsItemPricingQuantityBehavior::Allow->value,
     *                     'paymentCollected' => true,
     *                     'paidTrial' => false,
     *                     'quantityDiscounts' => [
     *                         '10' => 25,
     *                     ],
     *                     'discountReason' => new CreateoneormorenewproductsRequestProductsItemPricingDiscountReason([
     *                         'en' => 'Seasonal Promotion',
     *                     ]),
     *                     'discountDuration' => 1,
     *                     'reminderNotification' => new CreateoneormorenewproductsRequestProductsItemPricingReminderNotification([
     *                         'enabled' => true,
     *                         'interval' => CreateoneormorenewproductsRequestProductsItemPricingReminderNotificationInterval::Day->value,
     *                         'intervalLength' => 3,
     *                     ]),
     *                     'overdueNotification' => new CreateoneormorenewproductsRequestProductsItemPricingOverdueNotification([
     *                         'enabled' => true,
     *                         'interval' => CreateoneormorenewproductsRequestProductsItemPricingOverdueNotificationInterval::Day->value,
     *                         'intervalLength' => 3,
     *                         'amount' => 10,
     *                     ]),
     *                     'cancellation' => new CreateoneormorenewproductsRequestProductsItemPricingCancellation([
     *                         'interval' => CreateoneormorenewproductsRequestProductsItemPricingCancellationInterval::Month->value,
     *                         'intervalLength' => 2,
     *                     ]),
     *                 ]),
     *                 'badge' => new CreateoneormorenewproductsRequestProductsItemBadge([
     *                     'en' => 'Best Value',
     *                 ]),
     *                 'rank' => 1,
     *                 'description' => new CreateoneormorenewproductsRequestProductsItemDescription([
     *                     'summary' => new CreateoneormorenewproductsRequestProductsItemDescriptionSummary([
     *                         'en' => 'A lightweight, high-performance laptop.',
     *                     ]),
     *                     'action' => new CreateoneormorenewproductsRequestProductsItemDescriptionAction([
     *                         'en' => 'Buy now to experience unparalleled portability.',
     *                     ]),
     *                     'full' => new CreateoneormorenewproductsRequestProductsItemDescriptionFull([
     *                         'en' => 'The New Laptop is designed for students and professionals on the go.',
     *                     ]),
     *                 ]),
     *                 'fulfillment' => new CreateoneormorenewproductsRequestProductsItemFulfillment([
     *                     'instructions' => new CreateoneormorenewproductsRequestProductsItemFulfillmentInstructions([
     *                         'en' => 'Ships within 2-3 business days.',
     *                         'es' => 'Se envía en 2-3 días hábiles.',
     *                     ]),
     *                 ]),
     *                 'image' => 'https://example.com/images/new-laptop.jpg',
     *                 'format' => CreateoneormorenewproductsRequestProductsItemFormat::Digital->value,
     *                 'sku' => 'sku-98765',
     *                 'attributes' => new CreateoneormorenewproductsRequestProductsItemAttributes([
     *                     'color' => 'Silver',
     *                     'storage' => '512GB SSD',
     *                 ]),
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param CreateoneormorenewproductsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return (
     *    CreateProductsResponse
     *   |UpdateProductsResponse
     * )|null
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function createOrUpdate(CreateoneormorenewproductsRequest $request, ?array $options = null): CreateProductsResponse|UpdateProductsResponse|null
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "products",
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
                return JsonDecoder::decodeUnion($json, new Union(CreateProductsResponse::class, UpdateProductsResponse::class)); // @phpstan-ignore-line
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
     * Retrieves the details of an existing product with the given `product_path`.
     *
     * Example:
     * ```php
     * $client->products->retrieve(
     *     'premium-laptop',
     * );
     * ```
     *
     * @param string $productPath Unique identifier to reference a specific product, also known as the product path ID.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetProductsByPth
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $productPath, ?array $options = null): ?GetProductsByPth
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "products/{$productPath}",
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
                return GetProductsByPth::fromJson($json);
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
     * Deletes a product with the given `product_path`.
     *
     * Example:
     * ```php
     * $client->products->delete(
     *     'premium-laptop',
     * );
     * ```
     *
     * @param string $productPath Unique identifier to reference a specific product, also known as the product path ID.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeleteProductSuccessResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function delete(string $productPath, ?array $options = null): ?DeleteProductSuccessResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "products/{$productPath}",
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
                return DeleteProductSuccessResponse::fromJson($json);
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
     * Preview estimated indirect taxes (VAT, GST, sales tax) for products before checkout.
     *
     * Returns per-item details:
     * - `jurisdiction`, `taxType`, `taxRate`, `taxPercent`, `taxPrice`, and localized display amounts.
     *
     * Send requests as one or more country/currency groups:
     * - U.S. groups: include `zip` at the **group level** to compute sales tax. If omitted, the response may return `taxRate: 0` and `taxPrice: 0`. ZIP is only supported at the group level.
     * - Pricing:
     *
     *
     *   - Virtual/non-catalog items: `pricing.price` is required.
     *   - Catalog items: if `pricing.price` (or `price`) is provided, it overrides the catalog price for the preview.
     *
     * Example:
     * ```php
     * $client->products->previewTax(
     *     new TaxRequest([
     *         'groups' => [
     *             new TaxGroup([
     *                 'country' => 'US',
     *                 'currency' => 'USD',
     *                 'zip' => '35006',
     *                 'items' => [
     *                     new TaxGroupItem([
     *                         'product' => 'virtual-coaching',
     *                         'pricing' => new TaxGroupItemPricing([
     *                             'price' => 299,
     *                         ]),
     *                     ]),
     *                 ],
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param TaxRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TaxResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function previewTax(TaxRequest $request, ?array $options = null): ?TaxResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "products/tax",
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
                return TaxResponse::fromJson($json);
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
