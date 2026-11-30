<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class Proforma500ResponseError extends JsonSerializableType
{
    /**
     * @var ?string $subscriptionsProformaInvoice Specific error message.
     */
    #[JsonProperty('subscriptions.proforma.invoice')]
    public ?string $subscriptionsProformaInvoice;

    /**
     * @param array{
     *   subscriptionsProformaInvoice?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subscriptionsProformaInvoice = $values['subscriptionsProformaInvoice'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
