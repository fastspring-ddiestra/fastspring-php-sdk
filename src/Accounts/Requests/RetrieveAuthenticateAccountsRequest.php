<?php

namespace DFS\Accounts\Requests;

use DFS\Core\Json\JsonSerializableType;

class RetrieveAuthenticateAccountsRequest extends JsonSerializableType
{
    /**
     * @var ?int $sessionExpireMinutes Duration in minutes for the authenticated session. Minimum 1, maximum 44640 (31 days), default 1440 (24 hours).
     */
    public ?int $sessionExpireMinutes;

    /**
     * @param array{
     *   sessionExpireMinutes?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->sessionExpireMinutes = $values['sessionExpireMinutes'] ?? null;
    }
}
