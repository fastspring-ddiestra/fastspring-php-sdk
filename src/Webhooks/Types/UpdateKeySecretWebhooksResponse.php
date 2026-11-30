<?php

namespace DFS\Webhooks\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class UpdateKeySecretWebhooksResponse extends JsonSerializableType
{
    /**
     * @var ?string $url The URL of the webhook endpoint.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?string $action The action performed by the API.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the operation.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @param array{
     *   url?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->url = $values['url'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
