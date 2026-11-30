<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class GetDownloadIdResponseBadErrorsItem extends JsonSerializableType
{
    /**
     * @var ?string $errorCode A code representing the specific error condition.
     */
    #[JsonProperty('errorCode')]
    public ?string $errorCode;

    /**
     * @var ?string $field The name of the field or property involved in the error, if applicable.
     */
    #[JsonProperty('field')]
    public ?string $field;

    /**
     * @var ?string $message A description of this specific error.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?string $rejectedValue The value that was rejected or caused the error, if asynchronously.
     */
    #[JsonProperty('rejectedValue')]
    public ?string $rejectedValue;

    /**
     * @param array{
     *   errorCode?: ?string,
     *   field?: ?string,
     *   message?: ?string,
     *   rejectedValue?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->errorCode = $values['errorCode'] ?? null;
        $this->field = $values['field'] ?? null;
        $this->message = $values['message'] ?? null;
        $this->rejectedValue = $values['rejectedValue'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
