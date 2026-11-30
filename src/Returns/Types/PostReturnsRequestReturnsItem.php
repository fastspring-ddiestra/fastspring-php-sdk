<?php

namespace DFS\Returns\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DFS\Core\Types\ArrayType;

class PostReturnsRequestReturnsItem extends JsonSerializableType
{
    /**
     * @var string $order Unique identifier for the order being returned or the order reference.
     */
    #[JsonProperty('order')]
    public string $order;

    /**
     * Reason code for the return. The `reason` key in the request body accepts the following 10 unique values:
     *
     * | **Key**                      | **Reason**                                 |
     * |------------------------------|--------------------------------------------|
     * | `TAX_REFUND`                 | Tax return                                 |
     * | `PRODUCT_NOT_RECEIVED`       | Product not received                       |
     * | `PRODUCT_DIFFERENCE`         | Product not as expected                    |
     * | `FRAUD`                      | Fraudulent transaction                     |
     * | `ORDER_ERROR`                | Incorrect order or order error             |
     * | `DISCOUNT`                   | Discount or coupon                         |
     * | `DUPLICATE_ORDER`            | Duplicate order                            |
     * | `COMPATIBILITY_ISSUE`        | Compatibility issue                        |
     * | `OTHER`                      | Other reason                               |
     * | `NONE`                       | None                                       |
     *
     * If your payload contains a value that doesn't match those in this table, FastSpring will still create the return but insert `None` as the reason for the return.
     *
     * @var ?value-of<PostReturnsRequestReturnsItemReason> $reason
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @var ?string $note Optional, customer-visible note explaining the return reason.
     */
    #[JsonProperty('note')]
    public ?string $note;

    /**
     * Notify the customer of the return via email.
     *
     * - `ORIGINAL` = Yes, notify the customer.
     * - `NONE` = No notification.
     *
     * @var ?value-of<PostReturnsRequestReturnsItemNotification> $notification
     */
    #[JsonProperty('notification')]
    public ?string $notification;

    /**
     * @var ?value-of<PostReturnsRequestReturnsItemRefundType> $refundType Type of refund. Defaults to `FULL` if omitted.
     */
    #[JsonProperty('refundType')]
    public ?string $refundType;

    /**
     * @var ?array<PostReturnsRequestReturnsItemItemsItem> $items List of return items. Ignored when refundType = FULL.
     */
    #[JsonProperty('items'), ArrayType([PostReturnsRequestReturnsItemItemsItem::class])]
    public ?array $items;

    /**
     * @param array{
     *   order: string,
     *   reason?: ?value-of<PostReturnsRequestReturnsItemReason>,
     *   note?: ?string,
     *   notification?: ?value-of<PostReturnsRequestReturnsItemNotification>,
     *   refundType?: ?value-of<PostReturnsRequestReturnsItemRefundType>,
     *   items?: ?array<PostReturnsRequestReturnsItemItemsItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->order = $values['order'];
        $this->reason = $values['reason'] ?? null;
        $this->note = $values['note'] ?? null;
        $this->notification = $values['notification'] ?? null;
        $this->refundType = $values['refundType'] ?? null;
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
