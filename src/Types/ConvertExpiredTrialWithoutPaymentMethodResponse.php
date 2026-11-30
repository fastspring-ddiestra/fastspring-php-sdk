<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

/**
 * Response schema for reactivating a trial subscription.
 */
class ConvertExpiredTrialWithoutPaymentMethodResponse extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the reactivation session.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $currency The currency used for the subscription.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?int $expires Timestamp (in milliseconds) when the session expires.
     */
    #[JsonProperty('expires')]
    public ?int $expires;

    /**
     * @var ?string $order Unique identifier for the order, if any.
     */
    #[JsonProperty('order')]
    public ?string $order;

    /**
     * @var ?string $account Unique identifier for the buyer's account.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?float $subtotal Subtotal amount for the subscription.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?array<ConvertExpiredTrialWithoutPaymentMethodResponseItemsItem> $items List of items associated with the subscription.
     */
    #[JsonProperty('items'), ArrayType([ConvertExpiredTrialWithoutPaymentMethodResponseItemsItem::class])]
    public ?array $items;

    /**
     * @param array{
     *   id?: ?string,
     *   currency?: ?string,
     *   expires?: ?int,
     *   order?: ?string,
     *   account?: ?string,
     *   subtotal?: ?float,
     *   items?: ?array<ConvertExpiredTrialWithoutPaymentMethodResponseItemsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->expires = $values['expires'] ?? null;
        $this->order = $values['order'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->items = $values['items'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
