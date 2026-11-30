<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;
use DFS\Core\Types\ArrayType;

/**
 * Details about the order associated with the subscription.
 */
class SubscriptionEntriesResponseItemOrder extends JsonSerializableType
{
    /**
     * @var ?string $order Unique identifier for the order.
     */
    #[JsonProperty('order')]
    public ?string $order;

    /**
     * @var ?string $id Another identifier for the order.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $reference Order reference number.
     */
    #[JsonProperty('reference')]
    public ?string $reference;

    /**
     * @var ?string $buyerReference Reference for the buyer, if provided.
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
     * @var ?int $changed Timestamp of the last change.
     */
    #[JsonProperty('changed')]
    public ?int $changed;

    /**
     * @var ?int $changedValue Value of the timestamp of the last change.
     */
    #[JsonProperty('changedValue')]
    public ?int $changedValue;

    /**
     * @var ?int $changedInSeconds Timestamp in seconds of the last change.
     */
    #[JsonProperty('changedInSeconds')]
    public ?int $changedInSeconds;

    /**
     * @var ?string $changedDisplay Human-readable display of the change date.
     */
    #[JsonProperty('changedDisplay')]
    public ?string $changedDisplay;

    /**
     * @var ?DateTime $changedDisplayIso8601 ISO 8601 format of the change date.
     */
    #[JsonProperty('changedDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $changedDisplayIso8601;

    /**
     * @var ?string $changedDisplayEmailEnhancements Email-enhanced display of the change date.
     */
    #[JsonProperty('changedDisplayEmailEnhancements')]
    public ?string $changedDisplayEmailEnhancements;

    /**
     * @var ?string $changedDisplayEmailEnhancementsWithTime Enhanced display of the change date with time.
     */
    #[JsonProperty('changedDisplayEmailEnhancementsWithTime')]
    public ?string $changedDisplayEmailEnhancementsWithTime;

    /**
     * @var ?string $language Language code for the order.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?bool $live Indicates if the order is live.
     */
    #[JsonProperty('live')]
    public ?bool $live;

    /**
     * @var ?string $currency Currency used in the order.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $payoutCurrency Payout currency used in the order.
     */
    #[JsonProperty('payoutCurrency')]
    public ?string $payoutCurrency;

    /**
     * @var ?string $quote Quote identifier for the order.
     */
    #[JsonProperty('quote')]
    public ?string $quote;

    /**
     * @var ?string $invoiceUrl URL to the invoice of the order.
     */
    #[JsonProperty('invoiceUrl')]
    public ?string $invoiceUrl;

    /**
     * @var ?string $siteId Identifier for the site associated with the order.
     */
    #[JsonProperty('siteId')]
    public ?string $siteId;

    /**
     * @var ?string $account Identifier for the account associated with the order.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?float $total Total amount for the order.
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?string $totalDisplay Display of the total amount in currency format.
     */
    #[JsonProperty('totalDisplay')]
    public ?string $totalDisplay;

    /**
     * @var ?float $totalInPayoutCurrency Total amount in payout currency.
     */
    #[JsonProperty('totalInPayoutCurrency')]
    public ?float $totalInPayoutCurrency;

    /**
     * @var ?string $totalInPayoutCurrencyDisplay Display of the total in payout currency format.
     */
    #[JsonProperty('totalInPayoutCurrencyDisplay')]
    public ?string $totalInPayoutCurrencyDisplay;

    /**
     * @var ?float $tax Tax applied to the order.
     */
    #[JsonProperty('tax')]
    public ?float $tax;

    /**
     * @var ?string $taxDisplay Tax amount in currency format.
     */
    #[JsonProperty('taxDisplay')]
    public ?string $taxDisplay;

    /**
     * @var ?float $taxInPayoutCurrency Tax in payout currency.
     */
    #[JsonProperty('taxInPayoutCurrency')]
    public ?float $taxInPayoutCurrency;

    /**
     * @var ?string $taxInPayoutCurrencyDisplay Display of tax in payout currency format.
     */
    #[JsonProperty('taxInPayoutCurrencyDisplay')]
    public ?string $taxInPayoutCurrencyDisplay;

    /**
     * @var ?float $subtotal Subtotal of the order before tax and discounts.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Subtotal in currency format.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $subtotalInPayoutCurrency Subtotal in payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrency')]
    public ?float $subtotalInPayoutCurrency;

    /**
     * @var ?string $subtotalInPayoutCurrencyDisplay Display of the subtotal in payout currency format.
     */
    #[JsonProperty('subtotalInPayoutCurrencyDisplay')]
    public ?string $subtotalInPayoutCurrencyDisplay;

    /**
     * @var ?float $discount Discount applied to the order.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?string $discountDisplay Display of the discount in currency format.
     */
    #[JsonProperty('discountDisplay')]
    public ?string $discountDisplay;

    /**
     * @var ?float $discountInPayoutCurrency Discount in payout currency.
     */
    #[JsonProperty('discountInPayoutCurrency')]
    public ?float $discountInPayoutCurrency;

    /**
     * @var ?string $discountInPayoutCurrencyDisplay Display of the discount in payout currency format.
     */
    #[JsonProperty('discountInPayoutCurrencyDisplay')]
    public ?string $discountInPayoutCurrencyDisplay;

    /**
     * @var ?float $discountWithTax Discount including tax.
     */
    #[JsonProperty('discountWithTax')]
    public ?float $discountWithTax;

    /**
     * @var ?string $discountWithTaxDisplay Display of the discount with tax in currency format.
     */
    #[JsonProperty('discountWithTaxDisplay')]
    public ?string $discountWithTaxDisplay;

    /**
     * @var ?float $discountWithTaxInPayoutCurrency Discount with tax in payout currency.
     */
    #[JsonProperty('discountWithTaxInPayoutCurrency')]
    public ?float $discountWithTaxInPayoutCurrency;

    /**
     * @var ?string $discountWithTaxInPayoutCurrencyDisplay Display of discount with tax in payout currency.
     */
    #[JsonProperty('discountWithTaxInPayoutCurrencyDisplay')]
    public ?string $discountWithTaxInPayoutCurrencyDisplay;

    /**
     * @var ?string $billDescriptor Descriptor shown on billing statements.
     */
    #[JsonProperty('billDescriptor')]
    public ?string $billDescriptor;

    /**
     * @var ?SubscriptionEntriesResponseItemOrderPayment $payment Payment details for the order.
     */
    #[JsonProperty('payment')]
    public ?SubscriptionEntriesResponseItemOrderPayment $payment;

    /**
     * @var ?SubscriptionEntriesResponseItemOrderCustomer $customer Customer details associated with the order.
     */
    #[JsonProperty('customer')]
    public ?SubscriptionEntriesResponseItemOrderCustomer $customer;

    /**
     * @var ?SubscriptionEntriesResponseItemOrderAddress $address Billing address of the customer.
     */
    #[JsonProperty('address')]
    public ?SubscriptionEntriesResponseItemOrderAddress $address;

    /**
     * @var ?array<SubscriptionEntriesResponseItemOrderRecipientsItem> $recipients List of recipients associated with the order.
     */
    #[JsonProperty('recipients'), ArrayType([SubscriptionEntriesResponseItemOrderRecipientsItem::class])]
    public ?array $recipients;

    /**
     * @var ?array<string> $notes Notes or comments associated with the order.
     */
    #[JsonProperty('notes'), ArrayType(['string'])]
    public ?array $notes;

    /**
     * @var ?array<SubscriptionEntriesResponseItemOrderItemsItem> $items List of items in the order.
     */
    #[JsonProperty('items'), ArrayType([SubscriptionEntriesResponseItemOrderItemsItem::class])]
    public ?array $items;

    /**
     * @var ?array<SubscriptionEntriesResponseItemOrderReturnsItem> $returns List of returns associated with the order.
     */
    #[JsonProperty('returns'), ArrayType([SubscriptionEntriesResponseItemOrderReturnsItem::class])]
    public ?array $returns;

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
     *   payment?: ?SubscriptionEntriesResponseItemOrderPayment,
     *   customer?: ?SubscriptionEntriesResponseItemOrderCustomer,
     *   address?: ?SubscriptionEntriesResponseItemOrderAddress,
     *   recipients?: ?array<SubscriptionEntriesResponseItemOrderRecipientsItem>,
     *   notes?: ?array<string>,
     *   items?: ?array<SubscriptionEntriesResponseItemOrderItemsItem>,
     *   returns?: ?array<SubscriptionEntriesResponseItemOrderReturnsItem>,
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
        $this->returns = $values['returns'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
