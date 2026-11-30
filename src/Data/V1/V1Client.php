<?php

namespace DFS\Data\V1;

use DFS\Data\V1\Jobs\JobsClient;
use DFS\Data\V1\Util\UtilClient;
use DFS\Data\V1\Downloads\DownloadsClient;
use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Data\V1\Requests\GenerateSubscriptionReportRequest;
use DFS\Types\PostSubscriptionSyncResponse;
use DFS\Types\PostSubscriptionAsyncResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use DFS\Core\Json\JsonDecoder;
use DFS\Core\Types\Union;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use DFS\Data\V1\Requests\GenerateRevenueReportRequest;
use DFS\Types\PostRevenueSyncResponse;
use DFS\Types\PostRevenueAsyncResponse;

class V1Client
{
    /**
     * @var JobsClient $jobs
     */
    public JobsClient $jobs;

    /**
     * @var UtilClient $util
     */
    public UtilClient $util;

    /**
     * @var DownloadsClient $downloads
     */
    public DownloadsClient $downloads;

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
        $this->jobs = new JobsClient($this->client, $this->options);
        $this->util = new UtilClient($this->client, $this->options);
        $this->downloads = new DownloadsClient($this->client, $this->options);
    }

    /**
     * Generates a subscription report.
     *
     * You can apply filters on date range, country name, product name, and product path. For each filtered variable, you can define the columns you want to include in your report and how to group results.
     *
     * Example:
     * ```php
     * $client->data->v1->generateSubscriptionReport(
     *     new GenerateSubscriptionReportRequest([
     *         'filter' => new GenerateSubscriptionReportRequestFilter([
     *             'startDate' => new DateTime('2026-10-01'),
     *             'endDate' => new DateTime('2026-10-31'),
     *         ]),
     *         'reportColumns' => [
     *             'product_path',
     *             'subscribers',
     *             'mrr',
     *         ],
     *         'groupBy' => [
     *             'product_path',
     *         ],
     *         'pageCount' => 10,
     *         'pageNumber' => 1,
     *     ]),
     * );
     * ```
     *
     * @param GenerateSubscriptionReportRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return (
     *    PostSubscriptionSyncResponse
     *   |PostSubscriptionAsyncResponse
     * )|null
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function generateSubscriptionReport(GenerateSubscriptionReportRequest $request, ?array $options = null): PostSubscriptionSyncResponse|PostSubscriptionAsyncResponse|null
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "data/v1/subscription",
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
                return JsonDecoder::decodeUnion($json, new Union(PostSubscriptionSyncResponse::class, PostSubscriptionAsyncResponse::class)); // @phpstan-ignore-line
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
     * Generates a revenue report.
     *
     * You can apply filters on date range, country name, product name, and product path. For each filtered variable, you can define the columns you want to include in your report and how to group results.
     *
     * Example:
     * ```php
     * $client->data->v1->generateRevenueReport(
     *     new GenerateRevenueReportRequest([
     *         'filter' => new GenerateRevenueReportRequestFilter([
     *             'startDate' => new DateTime('2026-10-01'),
     *             'endDate' => new DateTime('2026-10-31'),
     *         ]),
     *         'reportColumns' => [
     *             'Product_Path',
     *             'Income_in_USD',
     *         ],
     *         'groupBy' => [
     *             'Product_Path',
     *         ],
     *         'pageCount' => 10,
     *         'pageNumber' => 1,
     *     ]),
     * );
     * ```
     *
     * @param GenerateRevenueReportRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return (
     *    PostRevenueSyncResponse
     *   |PostRevenueAsyncResponse
     * )|null
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function generateRevenueReport(GenerateRevenueReportRequest $request, ?array $options = null): PostRevenueSyncResponse|PostRevenueAsyncResponse|null
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "data/v1/revenue",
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
                return JsonDecoder::decodeUnion($json, new Union(PostRevenueSyncResponse::class, PostRevenueAsyncResponse::class)); // @phpstan-ignore-line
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
