<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Co-term data if applicable.
 */
class ProformaCreateInvoiceResponseCoTerm extends JsonSerializableType
{
    /**
     * @var ?string $account Account associated with the co-term.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?string $coTermGroupId ID of the co-term group.
     */
    #[JsonProperty('coTermGroupId')]
    public ?string $coTermGroupId;

    /**
     * @param array{
     *   account?: ?string,
     *   coTermGroupId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->account = $values['account'] ?? null;
        $this->coTermGroupId = $values['coTermGroupId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
