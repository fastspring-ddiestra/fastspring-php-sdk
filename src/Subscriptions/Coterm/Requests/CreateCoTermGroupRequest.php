<?php

namespace DFS\Subscriptions\Coterm\Requests;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Subscriptions\Coterm\Types\CreateCoTermGroupRequestCoTermGroup;

class CreateCoTermGroupRequest extends JsonSerializableType
{
    /**
     * @var string $accountId The ID of the account the subscriptions belong to.
     */
    #[JsonProperty('accountId')]
    public string $accountId;

    /**
     * @var CreateCoTermGroupRequestCoTermGroup $coTermGroup Container for the group details.
     */
    #[JsonProperty('coTermGroup')]
    public CreateCoTermGroupRequestCoTermGroup $coTermGroup;

    /**
     * @param array{
     *   accountId: string,
     *   coTermGroup: CreateCoTermGroupRequestCoTermGroup,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->accountId = $values['accountId'];
        $this->coTermGroup = $values['coTermGroup'];
    }
}
