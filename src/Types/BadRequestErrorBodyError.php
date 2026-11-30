<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Detailed error messages for the invalid fields.
 */
class BadRequestErrorBodyError extends JsonSerializableType
{
    /**
     * @var ?string $url Error message related to the URL field.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?string $hmacSecret Error message related to the HMAC secret.
     */
    #[JsonProperty('hmacSecret')]
    public ?string $hmacSecret;

    /**
     * @param array{
     *   url?: ?string,
     *   hmacSecret?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->url = $values['url'] ?? null;
        $this->hmacSecret = $values['hmacSecret'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
