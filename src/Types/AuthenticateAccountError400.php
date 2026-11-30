<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class AuthenticateAccountError400 extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $account The unique account identifier.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?string $result The outcome of the API request, indicating an error.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?AuthenticateAccountError400Error $error
     */
    #[JsonProperty('error')]
    public ?AuthenticateAccountError400Error $error;

    /**
     * @param array{
     *   action?: ?string,
     *   account?: ?string,
     *   result?: ?string,
     *   error?: ?AuthenticateAccountError400Error,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
