<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class RetrieveAuthenticateAccount extends JsonSerializableType
{
    /**
     * @var ?string $action The action performed by the API call.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result Indicates that the request has succeeded or failed.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @var ?string $account The unique account identifier.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?string $expires The timestamp of when the authenticated URL expires (<a href="https://www.iso.org/iso-8601-date-and-time-format.html">ISO 8601</a>). The API returns it without a time zone offset (for example `2026-11-26T11:23:08.31`), so it isn't typed as `date-time`.
     */
    #[JsonProperty('expires')]
    public ?string $expires;

    /**
     * @var ?string $url The URL of a customer's Account Management Portal.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @param array{
     *   action?: ?string,
     *   result?: ?string,
     *   account?: ?string,
     *   expires?: ?string,
     *   url?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->expires = $values['expires'] ?? null;
        $this->url = $values['url'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
