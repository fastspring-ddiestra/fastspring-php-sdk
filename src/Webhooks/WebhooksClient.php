<?php

namespace DFS\Webhooks;

use Psr\Http\Client\ClientInterface;
use DFS\Core\Client\RawClient;
use DFS\Webhooks\Requests\UpdateKeySecretWebhooksRequest;
use DFS\Webhooks\Types\UpdateKeySecretWebhooksResponse;
use DFS\Exceptions\FastspringException;
use DFS\Exceptions\FastspringApiException;
use DFS\Core\Json\JsonApiRequest;
use DFS\Environments;
use DFS\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;

class WebhooksClient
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
     * Updates the HMAC secret for a webhook endpoint.
     *
     *
     * The HMAC secret is a key used to create an encrypted hash of the webhook payload, ensuring the integrity and authenticity of messages sent to your webhook URL.
     *
     *
     * Ensure your server can decrypt messages with the new HMAC key before
     * updating. Discard the old HMAC secret after the update is completed.
     *
     *
     * Visit our [Message Security](https://developer.fastspring.com/reference/message-security) section for more details on how to use this HMAC secret.
     *
     * Example:
     * ```php
     * $client->webhooks->updateKeySecret(
     *     new UpdateKeySecretWebhooksRequest([
     *         'url' => 'https://example.com/webhook-endpoint',
     *         'hmacSecret' => 'newHmacSecret123456789',
     *     ]),
     * );
     * ```
     *
     * @param UpdateKeySecretWebhooksRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateKeySecretWebhooksResponse
     * @throws FastspringException
     * @throws FastspringApiException
     */
    public function updateKeySecret(UpdateKeySecretWebhooksRequest $request, ?array $options = null): ?UpdateKeySecretWebhooksResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Production->value,
                    path: "webhooks/keys",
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
                return UpdateKeySecretWebhooksResponse::fromJson($json);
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
