<?php

namespace DFS\Subscriptions\CancelSurvey;

use DFS\Subscriptions\CancelSurvey\Response\ResponseClient;
use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Subscriptions\CancelSurvey\Requests\RetrieveCancelSurveyRequest;
use DFS\Types\CancelSurveyReasonsResponse;
use DFS\Types\CancelSurveyRecordedResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use DFS\Core\Json\JsonDecoder;
use DFS\Core\Types\Union;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;

class CancelSurveyClient
{
    /**
     * @var ResponseClient $response
     */
    public ResponseClient $response;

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
        $this->response = new ResponseClient($this->client, $this->options);
    }

    /**
     * Retrieves the cancel survey state for a specific `subscriptionId`.
     * - If the subscription is **active**, returns the full list of cancel reasons for display.
     *
     * - If the subscription is **already canceled**, returns the selected reason, feedback, and language used during cancellation.
     *
     * Example:
     * ```php
     * $client->subscriptions->cancelSurvey->retrieve(
     *     '1abc2DE_FGhIjKLm3NoPQR',
     *     new RetrieveCancelSurveyRequest([]),
     * );
     * ```
     *
     * @param string $subscriptionId Unique identifier of the subscription.
     * @param RetrieveCancelSurveyRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return (
     *    CancelSurveyReasonsResponse
     *   |CancelSurveyRecordedResponse
     * )|null
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function retrieve(string $subscriptionId, RetrieveCancelSurveyRequest $request = new RetrieveCancelSurveyRequest(), ?array $options = null): CancelSurveyReasonsResponse|CancelSurveyRecordedResponse|null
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
                    path: "subscriptions/cancelSurvey/reasons/{$subscriptionId}",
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
                return JsonDecoder::decodeUnion($json, new Union(CancelSurveyReasonsResponse::class, CancelSurveyRecordedResponse::class)); // @phpstan-ignore-line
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
