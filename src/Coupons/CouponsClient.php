<?php

namespace DFS\Coupons;

use DFS\Coupons\Codes\CodesClient;
use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Coupons\Types\ListCouponsResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Coupons\Requests\CouponRequest;
use DFS\Coupons\Types\CreateCouponsResponse;
use DFS\Coupons\Requests\RetrieveCouponsRequest;
use DFS\Types\CouponResponse;
use DFS\Coupons\Requests\AddCodesRequest;
use DFS\Types\AddCodesSuccessResponse;
use DFS\Types\DeleteCouponSuccessResponse;

class CouponsClient
{
    /**
     * @var CodesClient $codes
     */
    public CodesClient $codes;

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
        $this->codes = new CodesClient($this->client, $this->options);
    }

    /**
     * Returns an array of all coupon path identifiers.
     *
     * **Note:** Returns path identifiers only — not full coupon objects.
     * Use `GET /coupons/{coupon_id}` to retrieve full details for a specific
     * coupon. Expansion is not supported on this endpoint.
     *
     * Example:
     * ```php
     * $client->coupons->list();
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
     * @return ?ListCouponsResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function list(?array $options = null): ?ListCouponsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "coupons",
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
                return ListCouponsResponse::fromJson($json);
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
     * Creates a new coupon or updates an existing one. The operation is
     * determined automatically based on whether the `coupon` path identifier
     * already exists — no separate update endpoint is required.
     *
     * The `action` field in the response confirms which operation was
     * performed: `coupon.create` or `coupon.update`.
     *
     * **Warning:** Including the `codes` array in an update request
     * permanently replaces all existing codes. Omit the `codes` field to
     * preserve existing codes.
     *
     * Example:
     * ```php
     * $client->coupons->create(
     *     new CouponRequest([
     *         'coupon' => 'summer-sale-2026',
     *         'orderLevelDiscount' => true,
     *         'discount' => new DiscountConfig([
     *             'type' => DiscountConfigType::Flat->value,
     *             'amount' => new DiscountConfigAmount([
     *                 'usd' => 10,
     *                 'eur' => 9,
     *                 'gbp' => 8,
     *             ]),
     *         ]),
     *         'reason' => new CouponRequestReason([
     *             'en' => 'Summer Sale — $10 off your order',
     *         ]),
     *         'limit' => 500,
     *         'available' => new Availability([
     *             'start' => '2026-06-01',
     *             'end' => '2026-08-31',
     *         ]),
     *         'codes' => [
     *             'SUMMER10',
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param CouponRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateCouponsResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function create(CouponRequest $request, ?array $options = null): ?CreateCouponsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "coupons",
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
                return CreateCouponsResponse::fromJson($json);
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
     * Returns full details for a specific coupon by its path identifier.
     *
     * Example:
     * ```php
     * $client->coupons->retrieve(
     *     'summer-sale-2026',
     *     new RetrieveCouponsRequest([]),
     * );
     * ```
     *
     * @param string $couponId The unique path identifier for the coupon.
     * @param RetrieveCouponsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CouponResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $couponId, RetrieveCouponsRequest $request = new RetrieveCouponsRequest(), ?array $options = null): ?CouponResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->expand != null) {
            $query['expand'] = $request->expand;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "coupons/{$couponId}",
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
                return CouponResponse::fromJson($json);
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
     * Adds new codes to an existing coupon. This operation is additive —
     * existing codes are preserved and the new codes are appended.
     *
     * **Code handling**
     *
     * - **Case:** Codes are normalized to uppercase on storage. `summer10`
     *   and `SUMMER10` are treated as the same code.
     * - **Duplicates:** Duplicate codes within a single request are
     *   accepted without error and echoed verbatim in the response, but
     *   storage silently dedupes to a single entry per unique
     *   (case-insensitive) code. Call
     *   `GET /coupons/{coupon_id}/codes` after a write to confirm the
     *   stored state.
     * - **Format:** Codes must contain only alphanumeric characters,
     *   hyphens, and underscores. Spaces and other special characters
     *   are rejected.
     *
     * Example:
     * ```php
     * $client->coupons->createCodes(
     *     'summer-sale-2026',
     *     new AddCodesRequest([
     *         'codes' => [
     *             'SUMMER10',
     *             'SUMMER20',
     *             'SUMMER30',
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $couponId The unique path identifier for the coupon.
     * @param AddCodesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?AddCodesSuccessResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function createCodes(string $couponId, AddCodesRequest $request, ?array $options = null): ?AddCodesSuccessResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "coupons/{$couponId}",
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
                return AddCodesSuccessResponse::fromJson($json);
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
     * Permanently deletes a coupon by its path identifier.
     *
     * **Warning:** A coupon cannot be deleted while it has active codes.
     * Remove all codes first using `DELETE /coupons/{coupon_id}/codes`,
     * then delete the coupon.
     *
     * Example:
     * ```php
     * $client->coupons->delete(
     *     'summer-sale-2026',
     * );
     * ```
     *
     * @param string $couponId The unique path identifier for the coupon.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeleteCouponSuccessResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function delete(string $couponId, ?array $options = null): ?DeleteCouponSuccessResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "coupons/{$couponId}",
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
                return DeleteCouponSuccessResponse::fromJson($json);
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
