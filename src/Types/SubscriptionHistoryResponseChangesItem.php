<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

class SubscriptionHistoryResponseChangesItem extends JsonSerializableType
{
    /**
     * @var ?int $insertTimestamp The timestamp when the change was inserted.
     */
    #[JsonProperty('insertTimestamp')]
    public ?int $insertTimestamp;

    /**
     * @var ?string $subscriptionId Unique identifier for the subscription.
     */
    #[JsonProperty('subscriptionId')]
    public ?string $subscriptionId;

    /**
     * @var ?string $siteId Unique identifier for the site.
     */
    #[JsonProperty('siteId')]
    public ?string $siteId;

    /**
     * @var ?string $changeId Unique identifier for the change.
     */
    #[JsonProperty('changeId')]
    public ?string $changeId;

    /**
     * @var ?bool $prorated Indicates if the change is prorated.
     */
    #[JsonProperty('prorated')]
    public ?bool $prorated;

    /**
     * @var ?string $orderId Unique identifier for the order associated with the change.
     */
    #[JsonProperty('orderId')]
    public ?string $orderId;

    /**
     * @var ?string $orderRef Reference for the order associated with the change.
     */
    #[JsonProperty('orderRef')]
    public ?string $orderRef;

    /**
     * @var ?string $itemType Type of item associated with the change.
     */
    #[JsonProperty('itemType')]
    public ?string $itemType;

    /**
     * @var ?string $itemId Unique identifier for the item.
     */
    #[JsonProperty('itemId')]
    public ?string $itemId;

    /**
     * @var ?string $itemProductPath Path of the product associated with the item.
     */
    #[JsonProperty('itemProductPath')]
    public ?string $itemProductPath;

    /**
     * @var ?string $itemProductDisplay Display name of the product associated with the item.
     */
    #[JsonProperty('itemProductDisplay')]
    public ?string $itemProductDisplay;

    /**
     * @var ?string $itemProductSku SKU of the product associated with the item.
     */
    #[JsonProperty('itemProductSku')]
    public ?string $itemProductSku;

    /**
     * @var ?string $changeType Type of change made to the subscription.
     */
    #[JsonProperty('changeType')]
    public ?string $changeType;

    /**
     * @var ?string $changedFrom Previous state or quantity of the item.
     */
    #[JsonProperty('changedFrom')]
    public ?string $changedFrom;

    /**
     * @var ?string $changedFromDisplay Display representation of the previous state or quantity.
     */
    #[JsonProperty('changedFromDisplay')]
    public ?string $changedFromDisplay;

    /**
     * @var ?string $changedTo Updated state or quantity of the item.
     */
    #[JsonProperty('changedTo')]
    public ?string $changedTo;

    /**
     * @var ?string $changedToDisplay Display representation of the updated state or quantity.
     */
    #[JsonProperty('changedToDisplay')]
    public ?string $changedToDisplay;

    /**
     * @param array{
     *   insertTimestamp?: ?int,
     *   subscriptionId?: ?string,
     *   siteId?: ?string,
     *   changeId?: ?string,
     *   prorated?: ?bool,
     *   orderId?: ?string,
     *   orderRef?: ?string,
     *   itemType?: ?string,
     *   itemId?: ?string,
     *   itemProductPath?: ?string,
     *   itemProductDisplay?: ?string,
     *   itemProductSku?: ?string,
     *   changeType?: ?string,
     *   changedFrom?: ?string,
     *   changedFromDisplay?: ?string,
     *   changedTo?: ?string,
     *   changedToDisplay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->insertTimestamp = $values['insertTimestamp'] ?? null;
        $this->subscriptionId = $values['subscriptionId'] ?? null;
        $this->siteId = $values['siteId'] ?? null;
        $this->changeId = $values['changeId'] ?? null;
        $this->prorated = $values['prorated'] ?? null;
        $this->orderId = $values['orderId'] ?? null;
        $this->orderRef = $values['orderRef'] ?? null;
        $this->itemType = $values['itemType'] ?? null;
        $this->itemId = $values['itemId'] ?? null;
        $this->itemProductPath = $values['itemProductPath'] ?? null;
        $this->itemProductDisplay = $values['itemProductDisplay'] ?? null;
        $this->itemProductSku = $values['itemProductSku'] ?? null;
        $this->changeType = $values['changeType'] ?? null;
        $this->changedFrom = $values['changedFrom'] ?? null;
        $this->changedFromDisplay = $values['changedFromDisplay'] ?? null;
        $this->changedTo = $values['changedTo'] ?? null;
        $this->changedToDisplay = $values['changedToDisplay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
