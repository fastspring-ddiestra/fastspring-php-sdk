<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class SubscriptionEntriesResponseItemOrderReturnsItem extends JsonSerializableType
{
    /**
     * @var ?string $return Return identifier for the order.
     */
    #[JsonProperty('return')]
    public ?string $return;

    /**
     * @var ?float $amount Amount returned.
     */
    #[JsonProperty('amount')]
    public ?float $amount;

    /**
     * @var ?string $amountDisplay Amount returned displayed in currency format.
     */
    #[JsonProperty('amountDisplay')]
    public ?string $amountDisplay;

    /**
     * @var ?float $amountInPayoutCurrency Amount returned in payout currency.
     */
    #[JsonProperty('amountInPayoutCurrency')]
    public ?float $amountInPayoutCurrency;

    /**
     * @var ?string $amountInPayoutCurrencyDisplay Display format of the amount in payout currency.
     */
    #[JsonProperty('amountInPayoutCurrencyDisplay')]
    public ?string $amountInPayoutCurrencyDisplay;

    /**
     * @param array{
     *   return?: ?string,
     *   amount?: ?float,
     *   amountDisplay?: ?string,
     *   amountInPayoutCurrency?: ?float,
     *   amountInPayoutCurrencyDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->return = $values['return'] ?? null;
        $this->amount = $values['amount'] ?? null;
        $this->amountDisplay = $values['amountDisplay'] ?? null;
        $this->amountInPayoutCurrency = $values['amountInPayoutCurrency'] ?? null;
        $this->amountInPayoutCurrencyDisplay = $values['amountInPayoutCurrencyDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
