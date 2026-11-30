<?php

namespace DFS\Webhooks\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateKeySecretWebhooksRequest extends JsonSerializableType
{
    /**
     * @var string $url The URL associated with the webhook endpoint.
     */
    #[JsonProperty('url')]
    public string $url;

    /**
     * @var string $hmacSecret The new HMAC secret key for signing webhook payloads.
     */
    #[JsonProperty('hmacSecret')]
    public string $hmacSecret;

    /**
     * @param array{
     *   url: string,
     *   hmacSecret: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->url = $values['url'];
        $this->hmacSecret = $values['hmacSecret'];
    }
}
