<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;
use DFS\Core\Types\ArrayType;

class GetOrdersById extends JsonSerializableType
{
    /**
     * @var ?string $order Unique order ID.
     */
    #[JsonProperty('order')]
    public ?string $order;

    /**
     * @var ?string $id Unique ID, same as order ID.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $reference External reference number.
     */
    #[JsonProperty('reference')]
    public ?string $reference;

    /**
     * @var ?string $buyerReference Purchase order number used as a reference for the buyer.
     */
    #[JsonProperty('buyerReference')]
    public ?string $buyerReference;

    /**
     * @var ?string $ipAddress IP address of the buyer.
     */
    #[JsonProperty('ipAddress')]
    public ?string $ipAddress;

    /**
     * @var ?bool $completed Indicates if the order is completed.
     */
    #[JsonProperty('completed')]
    public ?bool $completed;

    /**
     * @var ?int $changed Timestamp in milliseconds of last change.
     */
    #[JsonProperty('changed')]
    public ?int $changed;

    /**
     * @var ?int $changedValue Unix timestamp in milliseconds for the changed value.
     */
    #[JsonProperty('changedValue')]
    public ?int $changedValue;

    /**
     * @var ?int $changedInSeconds Unix timestamp in seconds indicating the last change.
     */
    #[JsonProperty('changedInSeconds')]
    public ?int $changedInSeconds;

    /**
     * @var ?string $changedDisplay Human-readable date format.
     */
    #[JsonProperty('changedDisplay')]
    public ?string $changedDisplay;

    /**
     * @var ?DateTime $changedDisplayIso8601 Date in ISO 8601 format.
     */
    #[JsonProperty('changedDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $changedDisplayIso8601;

    /**
     * @var ?string $changedDisplayEmailEnhancements Date in a format commonly used in emails.
     */
    #[JsonProperty('changedDisplayEmailEnhancements')]
    public ?string $changedDisplayEmailEnhancements;

    /**
     * @var ?string $changedDisplayEmailEnhancementsWithTime Date and time in a format commonly used in emails.
     */
    #[JsonProperty('changedDisplayEmailEnhancementsWithTime')]
    public ?string $changedDisplayEmailEnhancementsWithTime;

    /**
     * @var ?string $language Two-letter language code (<a href="https://en.wikipedia.org/wiki/List_of_ISO_639_language_codes">ISO 639</a>) of the order language.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?bool $live Indicates if the order is a live order or a test order; 'true' indicates a live order and 'false' indicates a test order.
     */
    #[JsonProperty('live')]
    public ?bool $live;

    /**
     * @var ?string $currency Three-letter currency code (<a href="https://en.wikipedia.org/wiki/ISO_4217">ISO 4217</a>) used in the order.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $payoutCurrency Currency used for payouts.
     */
    #[JsonProperty('payoutCurrency')]
    public ?string $payoutCurrency;

    /**
     * @var ?string $quote Sales estimate or proposal associated with the order. If no quote is applicable, this property returns a 'null' value.
     */
    #[JsonProperty('quote')]
    public ?string $quote;

    /**
     * @var ?string $invoiceUrl URL of the associated invoice.
     */
    #[JsonProperty('invoiceUrl')]
    public ?string $invoiceUrl;

    /**
     * @var ?string $paymentMethodType Payment method used (e.g., creditcard, paypal, amazon, wire)
     */
    #[JsonProperty('paymentMethodType')]
    public ?string $paymentMethodType;

    /**
     * @var ?DateTime $changedDate Date the order was last modified
     */
    #[JsonProperty('changedDate'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $changedDate;

    /**
     * @var ?string $changedDateDisplay Human-readable changed date
     */
    #[JsonProperty('changedDateDisplay')]
    public ?string $changedDateDisplay;

    /**
     * @var ?int $changedDateValue Changed date as epoch milliseconds
     */
    #[JsonProperty('changedDateValue')]
    public ?int $changedDateValue;

    /**
     * @var ?string $lastFourDigits Last four digits of payment card. Contains payment info.
     */
    #[JsonProperty('lastFourDigits')]
    public ?string $lastFourDigits;

    /**
     * @var ?string $paymentMethodEmail Email associated with payment method (e.g., PayPal email). Contains PII.
     */
    #[JsonProperty('paymentMethodEmail')]
    public ?string $paymentMethodEmail;

    /**
     * @var ?string $discountTotalDisplay Formatted total discount for display
     */
    #[JsonProperty('discountTotalDisplay')]
    public ?string $discountTotalDisplay;

    /**
     * @var ?string $siteId FastSpring-generated customer site or storefront ID.
     */
    #[JsonProperty('siteId')]
    public ?string $siteId;

    /**
     * @var ?string $account FastSpring-generated customer account ID.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?float $total Total amount of the order.
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?string $totalDisplay Display format of the total amount.
     */
    #[JsonProperty('totalDisplay')]
    public ?string $totalDisplay;

    /**
     * @var ?float $totalInPayoutCurrency Total amount of the order in the payout currency.
     */
    #[JsonProperty('totalInPayoutCurrency')]
    public ?float $totalInPayoutCurrency;

    /**
     * @var ?string $totalInPayoutCurrencyDisplay Display format of the total amount in the payout currency.
     */
    #[JsonProperty('totalInPayoutCurrencyDisplay')]
    public ?string $totalInPayoutCurrencyDisplay;

    /**
     * @var ?float $tax Tax amount.
     */
    #[JsonProperty('tax')]
    public ?float $tax;

    /**
     * @var ?string $taxDisplay Display format of the tax amount.
     */
    #[JsonProperty('taxDisplay')]
    public ?string $taxDisplay;

    /**
     * @var ?float $taxInPayoutCurrency Tax amount of the order in the payout currency.
     */
    #[JsonProperty('taxInPayoutCurrency')]
    public ?float $taxInPayoutCurrency;

    /**
     * @var ?string $taxInPayoutCurrencyDisplay Display format of the tax amount in the payout currency.
     */
    #[JsonProperty('taxInPayoutCurrencyDisplay')]
    public ?string $taxInPayoutCurrencyDisplay;

    /**
     * @var ?float $subtotal Subtotal amount of the order.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Display format of the subtotal amount.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $subtotalInPayoutCurrency Subtotal amount of the order in the payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrency')]
    public ?float $subtotalInPayoutCurrency;

    /**
     * @var ?string $subtotalInPayoutCurrencyDisplay Display format of the subtotal amount in the payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrencyDisplay')]
    public ?string $subtotalInPayoutCurrencyDisplay;

    /**
     * @var ?float $discount Total amount of all discounts associated with the order. This displays in the currency associated with the subscription instance.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?string $discountDisplay Total amount of all discounts associated with the order, formatted for display in the associated currency.
     */
    #[JsonProperty('discountDisplay')]
    public ?string $discountDisplay;

    /**
     * @var ?float $discountInPayoutCurrency Total amount of all discounts associated with the order, in your disbursement currency.
     */
    #[JsonProperty('discountInPayoutCurrency')]
    public ?float $discountInPayoutCurrency;

    /**
     * @var ?string $discountInPayoutCurrencyDisplay Total amount of all discounts associated with the order, formatted for display in your FastSpring disbursements currency.
     */
    #[JsonProperty('discountInPayoutCurrencyDisplay')]
    public ?string $discountInPayoutCurrencyDisplay;

    /**
     * @var ?float $discountWithTax Discount amount, including tax.
     */
    #[JsonProperty('discountWithTax')]
    public ?float $discountWithTax;

    /**
     * @var ?string $discountWithTaxDisplay Discount amount including tax, formatted for display in the transaction's currency.
     */
    #[JsonProperty('discountWithTaxDisplay')]
    public ?string $discountWithTaxDisplay;

    /**
     * @var ?float $discountWithTaxInPayoutCurrency Discount amount including tax, in the currency of your FastSpring disbursements.
     */
    #[JsonProperty('discountWithTaxInPayoutCurrency')]
    public ?float $discountWithTaxInPayoutCurrency;

    /**
     * @var ?string $discountWithTaxInPayoutCurrencyDisplay Discount amount including tax, formatted for display in the currency of your FastSpring disbursements.
     */
    #[JsonProperty('discountWithTaxInPayoutCurrencyDisplay')]
    public ?string $discountWithTaxInPayoutCurrencyDisplay;

    /**
     * @var ?string $billDescriptor The description information sent to the payment account for display on the customer's statement.
     */
    #[JsonProperty('billDescriptor')]
    public ?string $billDescriptor;

    /**
     * @var ?GetOrdersByIdPayment $payment Details about the transaction's payment method.
     */
    #[JsonProperty('payment')]
    public ?GetOrdersByIdPayment $payment;

    /**
     * @var ?GetOrdersByIdCustomer $customer
     */
    #[JsonProperty('customer')]
    public ?GetOrdersByIdCustomer $customer;

    /**
     * @var ?GetOrdersByIdAddress $address Address information associated with the order.
     */
    #[JsonProperty('address')]
    public ?GetOrdersByIdAddress $address;

    /**
     * @var ?array<GetOrdersByIdRecipientsItem> $recipients Customer and gift recipient information. This differs from customer and address information on gift purchases.
     */
    #[JsonProperty('recipients'), ArrayType([GetOrdersByIdRecipientsItem::class])]
    public ?array $recipients;

    /**
     * @var ?array<GetOrdersByIdNotesItem> $notes Internal order notes. You can add notes within the app.
     */
    #[JsonProperty('notes'), ArrayType([GetOrdersByIdNotesItem::class])]
    public ?array $notes;

    /**
     * @var ?array<GetOrdersByIdItemsItem> $items List of items in the order.
     */
    #[JsonProperty('items'), ArrayType([GetOrdersByIdItemsItem::class])]
    public ?array $items;

    /**
     * @var ?string $action The action performed by the API.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result The result of the action (e.g., success or error).
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @param array{
     *   order?: ?string,
     *   id?: ?string,
     *   reference?: ?string,
     *   buyerReference?: ?string,
     *   ipAddress?: ?string,
     *   completed?: ?bool,
     *   changed?: ?int,
     *   changedValue?: ?int,
     *   changedInSeconds?: ?int,
     *   changedDisplay?: ?string,
     *   changedDisplayIso8601?: ?DateTime,
     *   changedDisplayEmailEnhancements?: ?string,
     *   changedDisplayEmailEnhancementsWithTime?: ?string,
     *   language?: ?string,
     *   live?: ?bool,
     *   currency?: ?string,
     *   payoutCurrency?: ?string,
     *   quote?: ?string,
     *   invoiceUrl?: ?string,
     *   paymentMethodType?: ?string,
     *   changedDate?: ?DateTime,
     *   changedDateDisplay?: ?string,
     *   changedDateValue?: ?int,
     *   lastFourDigits?: ?string,
     *   paymentMethodEmail?: ?string,
     *   discountTotalDisplay?: ?string,
     *   siteId?: ?string,
     *   account?: ?string,
     *   total?: ?float,
     *   totalDisplay?: ?string,
     *   totalInPayoutCurrency?: ?float,
     *   totalInPayoutCurrencyDisplay?: ?string,
     *   tax?: ?float,
     *   taxDisplay?: ?string,
     *   taxInPayoutCurrency?: ?float,
     *   taxInPayoutCurrencyDisplay?: ?string,
     *   subtotal?: ?float,
     *   subtotalDisplay?: ?string,
     *   subtotalInPayoutCurrency?: ?float,
     *   subtotalInPayoutCurrencyDisplay?: ?string,
     *   discount?: ?float,
     *   discountDisplay?: ?string,
     *   discountInPayoutCurrency?: ?float,
     *   discountInPayoutCurrencyDisplay?: ?string,
     *   discountWithTax?: ?float,
     *   discountWithTaxDisplay?: ?string,
     *   discountWithTaxInPayoutCurrency?: ?float,
     *   discountWithTaxInPayoutCurrencyDisplay?: ?string,
     *   billDescriptor?: ?string,
     *   payment?: ?GetOrdersByIdPayment,
     *   customer?: ?GetOrdersByIdCustomer,
     *   address?: ?GetOrdersByIdAddress,
     *   recipients?: ?array<GetOrdersByIdRecipientsItem>,
     *   notes?: ?array<GetOrdersByIdNotesItem>,
     *   items?: ?array<GetOrdersByIdItemsItem>,
     *   action?: ?string,
     *   result?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->order = $values['order'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->reference = $values['reference'] ?? null;
        $this->buyerReference = $values['buyerReference'] ?? null;
        $this->ipAddress = $values['ipAddress'] ?? null;
        $this->completed = $values['completed'] ?? null;
        $this->changed = $values['changed'] ?? null;
        $this->changedValue = $values['changedValue'] ?? null;
        $this->changedInSeconds = $values['changedInSeconds'] ?? null;
        $this->changedDisplay = $values['changedDisplay'] ?? null;
        $this->changedDisplayIso8601 = $values['changedDisplayIso8601'] ?? null;
        $this->changedDisplayEmailEnhancements = $values['changedDisplayEmailEnhancements'] ?? null;
        $this->changedDisplayEmailEnhancementsWithTime = $values['changedDisplayEmailEnhancementsWithTime'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->live = $values['live'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->payoutCurrency = $values['payoutCurrency'] ?? null;
        $this->quote = $values['quote'] ?? null;
        $this->invoiceUrl = $values['invoiceUrl'] ?? null;
        $this->paymentMethodType = $values['paymentMethodType'] ?? null;
        $this->changedDate = $values['changedDate'] ?? null;
        $this->changedDateDisplay = $values['changedDateDisplay'] ?? null;
        $this->changedDateValue = $values['changedDateValue'] ?? null;
        $this->lastFourDigits = $values['lastFourDigits'] ?? null;
        $this->paymentMethodEmail = $values['paymentMethodEmail'] ?? null;
        $this->discountTotalDisplay = $values['discountTotalDisplay'] ?? null;
        $this->siteId = $values['siteId'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->totalDisplay = $values['totalDisplay'] ?? null;
        $this->totalInPayoutCurrency = $values['totalInPayoutCurrency'] ?? null;
        $this->totalInPayoutCurrencyDisplay = $values['totalInPayoutCurrencyDisplay'] ?? null;
        $this->tax = $values['tax'] ?? null;
        $this->taxDisplay = $values['taxDisplay'] ?? null;
        $this->taxInPayoutCurrency = $values['taxInPayoutCurrency'] ?? null;
        $this->taxInPayoutCurrencyDisplay = $values['taxInPayoutCurrencyDisplay'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->subtotalDisplay = $values['subtotalDisplay'] ?? null;
        $this->subtotalInPayoutCurrency = $values['subtotalInPayoutCurrency'] ?? null;
        $this->subtotalInPayoutCurrencyDisplay = $values['subtotalInPayoutCurrencyDisplay'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->discountDisplay = $values['discountDisplay'] ?? null;
        $this->discountInPayoutCurrency = $values['discountInPayoutCurrency'] ?? null;
        $this->discountInPayoutCurrencyDisplay = $values['discountInPayoutCurrencyDisplay'] ?? null;
        $this->discountWithTax = $values['discountWithTax'] ?? null;
        $this->discountWithTaxDisplay = $values['discountWithTaxDisplay'] ?? null;
        $this->discountWithTaxInPayoutCurrency = $values['discountWithTaxInPayoutCurrency'] ?? null;
        $this->discountWithTaxInPayoutCurrencyDisplay = $values['discountWithTaxInPayoutCurrencyDisplay'] ?? null;
        $this->billDescriptor = $values['billDescriptor'] ?? null;
        $this->payment = $values['payment'] ?? null;
        $this->customer = $values['customer'] ?? null;
        $this->address = $values['address'] ?? null;
        $this->recipients = $values['recipients'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->items = $values['items'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->result = $values['result'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
