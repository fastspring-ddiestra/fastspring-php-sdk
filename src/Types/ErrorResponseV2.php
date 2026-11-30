<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class ErrorResponseV2 extends JsonSerializableType
{
    /**
     * @var string $code Machine-readable error code
     */
    #[JsonProperty('code')]
    public string $code;

    /**
     * @var string $message Human-readable error description
     */
    #[JsonProperty('message')]
    public string $message;

    /**
     * @param array{
     *   code: string,
     *   message: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->code = $values['code'];
        $this->message = $values['message'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
