<?php

namespace DFS\Coupons\Codes;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Types\CouponCodesResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Types\DeleteCodesSuccessResponse;

class CodesClient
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
     * Returns all codes associated with a coupon.
     *
     * **Note:** Use this endpoint to retrieve the full list of codes for
     * coupons with more than 1,000 codes. The `GET /coupons/{coupon_id}`
     * endpoint returns a maximum of 1,000 codes.
     *
     * Example:
     * ```php
     * $client->coupons->codes->list(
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
     * @return ?CouponCodesResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function list(string $couponId, ?array $options = null): ?CouponCodesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "coupons/{$couponId}/codes",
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
                return CouponCodesResponse::fromJson($json);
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
     * Permanently deletes all codes for a coupon.
     *
     * **Warning:** After this operation, the coupon will have no active
     * codes and cannot be applied at checkout until new codes are added
     * via `POST /coupons/{coupon_id}`.
     *
     * Example:
     * ```php
     * $client->coupons->codes->delete(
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
     * @return ?DeleteCodesSuccessResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function delete(string $couponId, ?array $options = null): ?DeleteCodesSuccessResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "coupons/{$couponId}/codes",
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
                return DeleteCodesSuccessResponse::fromJson($json);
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
