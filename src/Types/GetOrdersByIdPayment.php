<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;

/**
 * Details about the transaction's payment method.
 */
class GetOrdersByIdPayment extends JsonSerializableType
{
    /**
     * @var ?string $type Payment method used for the order, such as "paypal", "amazon", "applepay", "creditcard", "kakaopay", "test", "bank", "alipay", "purchase-order", or "free".
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $creditcard Appears when payment.type = creditcard. Type of credit or debit card used for the order, such as "visa", "mastercard", "amex", "discover", "jcb", "carteblanche", "dinersclub", or "unionpay".
     */
    #[JsonProperty('creditcard')]
    public ?string $creditcard;

    /**
     * @var ?string $cardEnding Appears when payment.type = bank. Type of bank transfer used to pay for the order, such as "wire", "brazilwire", "ideal", "giropay", "sofort", "ecard", "sepa", or "alipay".
     */
    #[JsonProperty('cardEnding')]
    public ?string $cardEnding;

    /**
     * @var ?string $bank Appears when payment.type = creditcard. Last four digits of the card number used for the order.
     */
    #[JsonProperty('bank')]
    public ?string $bank;

    /**
     * @param array{
     *   type?: ?string,
     *   creditcard?: ?string,
     *   cardEnding?: ?string,
     *   bank?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->creditcard = $values['creditcard'] ?? null;
        $this->cardEnding = $values['cardEnding'] ?? null;
        $this->bank = $values['bank'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
