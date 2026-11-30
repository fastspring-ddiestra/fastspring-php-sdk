<?php

namespace DFS\Data\V1\Downloads;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use Psr\Http\Client\ClientExceptionInterface;

class DownloadsClient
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
     * Downloads a report with the given `job_id`.
     *
     * Example:
     * ```php
     * $client->data->v1->downloads->retrieve(
     *     'job_id',
     * );
     * ```
     *
     * @param string $jobId A unique identifier for the job.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return string
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $jobId, ?array $options = null): string
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "data/v1/downloads/{$jobId}",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                return $response->getBody()->getContents();
            }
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
