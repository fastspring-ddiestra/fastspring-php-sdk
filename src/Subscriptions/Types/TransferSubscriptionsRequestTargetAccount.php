<?php

namespace DFS\Subscriptions\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class TransferSubscriptionsRequestTargetAccount extends JsonSerializableType
{
    /**
     * @var string $email Email address for the target account owner.
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var TransferSubscriptionsRequestTargetAccountAccount $account
     */
    #[JsonProperty('account')]
    public TransferSubscriptionsRequestTargetAccountAccount $account;

    /**
     * @param array{
     *   email: string,
     *   account: TransferSubscriptionsRequestTargetAccountAccount,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->email = $values['email'];
        $this->account = $values['account'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
