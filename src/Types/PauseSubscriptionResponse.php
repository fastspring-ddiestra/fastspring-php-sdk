<?php

namespace DFS\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Core\Json\JsonProperty;
use DateTime;
use DFS\Core\Types\Date;
use DFS\Core\Types\ArrayType;

/**
 * Detailed subscription information.
 */
class PauseSubscriptionResponse extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the subscription.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $quote Quote associated with the subscription, if any.
     */
    #[JsonProperty('quote')]
    public ?string $quote;

    /**
     * @var ?string $subscription Unique identifier for the subscription.
     */
    #[JsonProperty('subscription')]
    public ?string $subscription;

    /**
     * @var ?bool $active Indicates if the subscription is active.
     */
    #[JsonProperty('active')]
    public ?bool $active;

    /**
     * @var ?string $state Current state of the subscription (e.g., active, paused).
     */
    #[JsonProperty('state')]
    public ?string $state;

    /**
     * @var ?bool $isSubscriptionEligibleForPauseByBuyer Indicates if the subscription can be paused by the buyer.
     */
    #[JsonProperty('isSubscriptionEligibleForPauseByBuyer')]
    public ?bool $isSubscriptionEligibleForPauseByBuyer;

    /**
     * @var ?bool $isPauseScheduled Indicates if a pause is scheduled for the subscription.
     */
    #[JsonProperty('isPauseScheduled')]
    public ?bool $isPauseScheduled;

    /**
     * @var ?int $changed Timestamp of the last change in milliseconds.
     */
    #[JsonProperty('changed')]
    public ?int $changed;

    /**
     * @var ?int $changedValue Value of the last change in milliseconds.
     */
    #[JsonProperty('changedValue')]
    public ?int $changedValue;

    /**
     * @var ?int $changedInSeconds Timestamp of the last change in seconds.
     */
    #[JsonProperty('changedInSeconds')]
    public ?int $changedInSeconds;

    /**
     * @var ?string $changedDisplay Formatted display of the last change date.
     */
    #[JsonProperty('changedDisplay')]
    public ?string $changedDisplay;

    /**
     * @var ?DateTime $changedDisplayIso8601 ISO 8601 formatted last change date.
     */
    #[JsonProperty('changedDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $changedDisplayIso8601;

    /**
     * @var ?string $changedDisplayEmailEnhancements Email-friendly formatted last change date.
     */
    #[JsonProperty('changedDisplayEmailEnhancements')]
    public ?string $changedDisplayEmailEnhancements;

    /**
     * @var ?string $changedDisplayEmailEnhancementsWithTime Email-friendly formatted last change date with time.
     */
    #[JsonProperty('changedDisplayEmailEnhancementsWithTime')]
    public ?string $changedDisplayEmailEnhancementsWithTime;

    /**
     * @var ?bool $live Indicates if the subscription is live or in test mode.
     */
    #[JsonProperty('live')]
    public ?bool $live;

    /**
     * @var ?string $currency Currency code of the subscription.
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?string $account Identifier for the account associated with the subscription.
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?string $product Identifier for the subscription product.
     */
    #[JsonProperty('product')]
    public ?string $product;

    /**
     * @var ?string $sku SKU of the subscription product, if available.
     */
    #[JsonProperty('sku')]
    public ?string $sku;

    /**
     * @var ?string $display Display name of the subscription product.
     */
    #[JsonProperty('display')]
    public ?string $display;

    /**
     * @var ?int $quantity Quantity of the subscription product.
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?bool $adhoc Indicates if the subscription is ad hoc.
     */
    #[JsonProperty('adhoc')]
    public ?bool $adhoc;

    /**
     * @var ?bool $autoRenew Indicates if the subscription auto-renews.
     */
    #[JsonProperty('autoRenew')]
    public ?bool $autoRenew;

    /**
     * @var ?float $price Price of the subscription.
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @var ?string $priceDisplay Formatted price of the subscription.
     */
    #[JsonProperty('priceDisplay')]
    public ?string $priceDisplay;

    /**
     * @var ?float $priceInPayoutCurrency Price in the payout currency.
     */
    #[JsonProperty('priceInPayoutCurrency')]
    public ?float $priceInPayoutCurrency;

    /**
     * @var ?string $priceInPayoutCurrencyDisplay Formatted price in the payout currency.
     */
    #[JsonProperty('priceInPayoutCurrencyDisplay')]
    public ?string $priceInPayoutCurrencyDisplay;

    /**
     * @var ?float $discount Discount applied to the subscription.
     */
    #[JsonProperty('discount')]
    public ?float $discount;

    /**
     * @var ?string $discountDisplay Formatted display of the discount.
     */
    #[JsonProperty('discountDisplay')]
    public ?string $discountDisplay;

    /**
     * @var ?float $discountInPayoutCurrency Discount in the payout currency.
     */
    #[JsonProperty('discountInPayoutCurrency')]
    public ?float $discountInPayoutCurrency;

    /**
     * @var ?string $discountInPayoutCurrencyDisplay Formatted discount in the payout currency.
     */
    #[JsonProperty('discountInPayoutCurrencyDisplay')]
    public ?string $discountInPayoutCurrencyDisplay;

    /**
     * @var ?float $subtotal Subtotal of the subscription.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?string $subtotalDisplay Formatted display of the subtotal.
     */
    #[JsonProperty('subtotalDisplay')]
    public ?string $subtotalDisplay;

    /**
     * @var ?float $subtotalInPayoutCurrency Subtotal in the payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrency')]
    public ?float $subtotalInPayoutCurrency;

    /**
     * @var ?string $subtotalInPayoutCurrencyDisplay Formatted subtotal in the payout currency.
     */
    #[JsonProperty('subtotalInPayoutCurrencyDisplay')]
    public ?string $subtotalInPayoutCurrencyDisplay;

    /**
     * @var ?int $next Timestamp for the next billing date (in milliseconds).
     */
    #[JsonProperty('next')]
    public ?int $next;

    /**
     * @var ?int $nextValue Value of the next billing date in milliseconds.
     */
    #[JsonProperty('nextValue')]
    public ?int $nextValue;

    /**
     * @var ?int $nextInSeconds Timestamp for the next billing date in seconds.
     */
    #[JsonProperty('nextInSeconds')]
    public ?int $nextInSeconds;

    /**
     * @var ?string $nextDisplay Formatted display of the next billing date.
     */
    #[JsonProperty('nextDisplay')]
    public ?string $nextDisplay;

    /**
     * @var ?DateTime $nextDisplayIso8601 ISO 8601 formatted next billing date.
     */
    #[JsonProperty('nextDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $nextDisplayIso8601;

    /**
     * @var ?string $end End date of the subscription, if applicable.
     */
    #[JsonProperty('end')]
    public ?string $end;

    /**
     * @var ?string $endValue Value of the end date of the subscription, if applicable.
     */
    #[JsonProperty('endValue')]
    public ?string $endValue;

    /**
     * @var ?int $endInSeconds End date of the subscription in seconds.
     */
    #[JsonProperty('endInSeconds')]
    public ?int $endInSeconds;

    /**
     * @var ?string $endDisplay Formatted display of the end date of the subscription.
     */
    #[JsonProperty('endDisplay')]
    public ?string $endDisplay;

    /**
     * @var ?DateTime $endDisplayIso8601 ISO 8601 formatted end date of the subscription.
     */
    #[JsonProperty('endDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $endDisplayIso8601;

    /**
     * @var ?string $canceledDate Date the subscription was canceled, if applicable.
     */
    #[JsonProperty('canceledDate')]
    public ?string $canceledDate;

    /**
     * @var ?string $canceledDateValue Value of the canceled date of the subscription.
     */
    #[JsonProperty('canceledDateValue')]
    public ?string $canceledDateValue;

    /**
     * @var ?int $canceledDateInSeconds Timestamp of the canceled date in seconds.
     */
    #[JsonProperty('canceledDateInSeconds')]
    public ?int $canceledDateInSeconds;

    /**
     * @var ?string $canceledDateDisplay Formatted display of the canceled date.
     */
    #[JsonProperty('canceledDateDisplay')]
    public ?string $canceledDateDisplay;

    /**
     * @var ?DateTime $canceledDateDisplayIso8601 ISO 8601 formatted canceled date.
     */
    #[JsonProperty('canceledDateDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $canceledDateDisplayIso8601;

    /**
     * @var ?string $deactivationDate Date the subscription was deactivated, if applicable.
     */
    #[JsonProperty('deactivationDate')]
    public ?string $deactivationDate;

    /**
     * @var ?string $deactivationDateValue Value of the deactivation date of the subscription.
     */
    #[JsonProperty('deactivationDateValue')]
    public ?string $deactivationDateValue;

    /**
     * @var ?int $deactivationDateInSeconds Deactivation date of the subscription in seconds.
     */
    #[JsonProperty('deactivationDateInSeconds')]
    public ?int $deactivationDateInSeconds;

    /**
     * @var ?string $deactivationDateDisplay Formatted display of the deactivation date.
     */
    #[JsonProperty('deactivationDateDisplay')]
    public ?string $deactivationDateDisplay;

    /**
     * @var ?DateTime $deactivationDateDisplayIso8601 ISO 8601 formatted deactivation date.
     */
    #[JsonProperty('deactivationDateDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $deactivationDateDisplayIso8601;

    /**
     * @var ?int $sequence Sequence number of the subscription's billing cycle.
     */
    #[JsonProperty('sequence')]
    public ?int $sequence;

    /**
     * @var ?string $periods Total number of billing periods, if applicable.
     */
    #[JsonProperty('periods')]
    public ?string $periods;

    /**
     * @var ?string $remainingPeriods Remaining billing periods, if applicable.
     */
    #[JsonProperty('remainingPeriods')]
    public ?string $remainingPeriods;

    /**
     * @var ?int $begin Timestamp of the subscription start date in milliseconds.
     */
    #[JsonProperty('begin')]
    public ?int $begin;

    /**
     * @var ?int $beginValue Value of the subscription start date in milliseconds.
     */
    #[JsonProperty('beginValue')]
    public ?int $beginValue;

    /**
     * @var ?int $beginInSeconds Subscription start date in seconds.
     */
    #[JsonProperty('beginInSeconds')]
    public ?int $beginInSeconds;

    /**
     * @var ?string $beginDisplay Formatted display of the subscription start date.
     */
    #[JsonProperty('beginDisplay')]
    public ?string $beginDisplay;

    /**
     * @var ?DateTime $beginDisplayIso8601 ISO 8601 formatted subscription start date.
     */
    #[JsonProperty('beginDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $beginDisplayIso8601;

    /**
     * @var ?string $beginDisplayEmailEnhancements Email-friendly formatted subscription start date.
     */
    #[JsonProperty('beginDisplayEmailEnhancements')]
    public ?string $beginDisplayEmailEnhancements;

    /**
     * @var ?string $beginDisplayEmailEnhancementsWithTime Email-friendly formatted subscription start date with time.
     */
    #[JsonProperty('beginDisplayEmailEnhancementsWithTime')]
    public ?string $beginDisplayEmailEnhancementsWithTime;

    /**
     * @var ?string $nextDisplayEmailEnhancements Email-friendly formatted next billing date.
     */
    #[JsonProperty('nextDisplayEmailEnhancements')]
    public ?string $nextDisplayEmailEnhancements;

    /**
     * @var ?string $nextDisplayEmailEnhancementsWithTime Email-friendly formatted next billing date with time.
     */
    #[JsonProperty('nextDisplayEmailEnhancementsWithTime')]
    public ?string $nextDisplayEmailEnhancementsWithTime;

    /**
     * @var ?string $intervalUnit Unit of the billing interval (e.g., year, month).
     */
    #[JsonProperty('intervalUnit')]
    public ?string $intervalUnit;

    /**
     * @var ?string $intervalUnitAbbreviation Abbreviation for the billing interval unit.
     */
    #[JsonProperty('intervalUnitAbbreviation')]
    public ?string $intervalUnitAbbreviation;

    /**
     * @var ?int $intervalLength Length of the billing interval.
     */
    #[JsonProperty('intervalLength')]
    public ?int $intervalLength;

    /**
     * @var ?bool $intervalLengthGtOne Indicates if the interval length is greater than one.
     */
    #[JsonProperty('intervalLengthGtOne')]
    public ?bool $intervalLengthGtOne;

    /**
     * @var ?string $nextChargeCurrency Currency for the next charge.
     */
    #[JsonProperty('nextChargeCurrency')]
    public ?string $nextChargeCurrency;

    /**
     * @var ?int $nextChargeDate Timestamp for the next charge date in milliseconds.
     */
    #[JsonProperty('nextChargeDate')]
    public ?int $nextChargeDate;

    /**
     * @var ?int $nextChargeDateValue Value of the next charge date in milliseconds.
     */
    #[JsonProperty('nextChargeDateValue')]
    public ?int $nextChargeDateValue;

    /**
     * @var ?int $nextChargeDateInSeconds Next charge date in seconds.
     */
    #[JsonProperty('nextChargeDateInSeconds')]
    public ?int $nextChargeDateInSeconds;

    /**
     * @var ?string $nextChargeDateDisplay Formatted display of the next charge date.
     */
    #[JsonProperty('nextChargeDateDisplay')]
    public ?string $nextChargeDateDisplay;

    /**
     * @var ?DateTime $nextChargeDateDisplayIso8601 ISO 8601 formatted next charge date.
     */
    #[JsonProperty('nextChargeDateDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $nextChargeDateDisplayIso8601;

    /**
     * @var ?float $nextChargePreTax Pre-tax amount of the next charge.
     */
    #[JsonProperty('nextChargePreTax')]
    public ?float $nextChargePreTax;

    /**
     * @var ?string $nextChargePreTaxDisplay Formatted pre-tax amount of the next charge.
     */
    #[JsonProperty('nextChargePreTaxDisplay')]
    public ?string $nextChargePreTaxDisplay;

    /**
     * @var ?float $nextChargePreTaxInPayoutCurrency Pre-tax amount of the next charge in the payout currency.
     */
    #[JsonProperty('nextChargePreTaxInPayoutCurrency')]
    public ?float $nextChargePreTaxInPayoutCurrency;

    /**
     * @var ?string $nextChargePreTaxInPayoutCurrencyDisplay Formatted pre-tax amount in the payout currency.
     */
    #[JsonProperty('nextChargePreTaxInPayoutCurrencyDisplay')]
    public ?string $nextChargePreTaxInPayoutCurrencyDisplay;

    /**
     * @var ?float $nextChargeTotal Total amount of the next charge.
     */
    #[JsonProperty('nextChargeTotal')]
    public ?float $nextChargeTotal;

    /**
     * @var ?string $nextChargeTotalDisplay Formatted total amount of the next charge.
     */
    #[JsonProperty('nextChargeTotalDisplay')]
    public ?string $nextChargeTotalDisplay;

    /**
     * @var ?float $nextChargeTotalInPayoutCurrency Total amount in the payout currency.
     */
    #[JsonProperty('nextChargeTotalInPayoutCurrency')]
    public ?float $nextChargeTotalInPayoutCurrency;

    /**
     * @var ?string $nextChargeTotalInPayoutCurrencyDisplay Formatted total amount in the payout currency.
     */
    #[JsonProperty('nextChargeTotalInPayoutCurrencyDisplay')]
    public ?string $nextChargeTotalInPayoutCurrencyDisplay;

    /**
     * @var ?string $nextNotificationType Type of the next notification (e.g., PAYMENT_REMINDER).
     */
    #[JsonProperty('nextNotificationType')]
    public ?string $nextNotificationType;

    /**
     * @var ?int $nextNotificationDate Timestamp for the next notification date in milliseconds.
     */
    #[JsonProperty('nextNotificationDate')]
    public ?int $nextNotificationDate;

    /**
     * @var ?int $nextNotificationDateValue Value of the next notification date in milliseconds.
     */
    #[JsonProperty('nextNotificationDateValue')]
    public ?int $nextNotificationDateValue;

    /**
     * @var ?int $nextNotificationDateInSeconds Next notification date in seconds.
     */
    #[JsonProperty('nextNotificationDateInSeconds')]
    public ?int $nextNotificationDateInSeconds;

    /**
     * @var ?string $nextNotificationDateDisplay Formatted display of the next notification date.
     */
    #[JsonProperty('nextNotificationDateDisplay')]
    public ?string $nextNotificationDateDisplay;

    /**
     * @var ?DateTime $nextNotificationDateDisplayIso8601 ISO 8601 formatted next notification date.
     */
    #[JsonProperty('nextNotificationDateDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $nextNotificationDateDisplayIso8601;

    /**
     * @var ?PauseSubscriptionResponsePaymentReminder $paymentReminder Details about the payment reminder interval.
     */
    #[JsonProperty('paymentReminder')]
    public ?PauseSubscriptionResponsePaymentReminder $paymentReminder;

    /**
     * @var ?PauseSubscriptionResponsePaymentOverdue $paymentOverdue Details about overdue payment settings.
     */
    #[JsonProperty('paymentOverdue')]
    public ?PauseSubscriptionResponsePaymentOverdue $paymentOverdue;

    /**
     * @var ?PauseSubscriptionResponseCancellationSetting $cancellationSetting Settings related to subscription cancellation.
     */
    #[JsonProperty('cancellationSetting')]
    public ?PauseSubscriptionResponseCancellationSetting $cancellationSetting;

    /**
     * @var ?int $pauseDate Timestamp of the pause date in milliseconds.
     */
    #[JsonProperty('pauseDate')]
    public ?int $pauseDate;

    /**
     * @var ?int $pauseDateValue Value of the pause date in milliseconds.
     */
    #[JsonProperty('pauseDateValue')]
    public ?int $pauseDateValue;

    /**
     * @var ?int $pauseDateInSeconds Pause date in seconds.
     */
    #[JsonProperty('pauseDateInSeconds')]
    public ?int $pauseDateInSeconds;

    /**
     * @var ?string $pauseDateDisplay Formatted display of the pause date.
     */
    #[JsonProperty('pauseDateDisplay')]
    public ?string $pauseDateDisplay;

    /**
     * @var ?DateTime $pauseDateDisplayIso8601 ISO 8601 formatted pause date.
     */
    #[JsonProperty('pauseDateDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $pauseDateDisplayIso8601;

    /**
     * @var ?int $resumeDate Timestamp of the resume date in milliseconds.
     */
    #[JsonProperty('resumeDate')]
    public ?int $resumeDate;

    /**
     * @var ?int $resumeDateValue Value of the resume date in milliseconds.
     */
    #[JsonProperty('resumeDateValue')]
    public ?int $resumeDateValue;

    /**
     * @var ?int $resumeDateInSeconds Resume date in seconds.
     */
    #[JsonProperty('resumeDateInSeconds')]
    public ?int $resumeDateInSeconds;

    /**
     * @var ?string $resumeDateDisplay Formatted display of the resume date.
     */
    #[JsonProperty('resumeDateDisplay')]
    public ?string $resumeDateDisplay;

    /**
     * @var ?DateTime $resumeDateDisplayIso8601 ISO 8601 formatted resume date.
     */
    #[JsonProperty('resumeDateDisplayISO8601'), Date(Date::TYPE_DATE)]
    public ?DateTime $resumeDateDisplayIso8601;

    /**
     * @var ?array<string, mixed> $fulfillments Fulfillment details for the subscription.
     */
    #[JsonProperty('fulfillments'), ArrayType(['string' => 'mixed'])]
    public ?array $fulfillments;

    /**
     * @var ?array<PauseSubscriptionResponseInstructionsItem> $instructions Array of instruction objects providing details about subscription periods.
     */
    #[JsonProperty('instructions'), ArrayType([PauseSubscriptionResponseInstructionsItem::class])]
    public ?array $instructions;

    /**
     * @var ?string $initialOrderId Unique identifier for the initial order associated with the subscription.
     */
    #[JsonProperty('initialOrderId')]
    public ?string $initialOrderId;

    /**
     * @var ?string $initialOrderReference Reference number for the initial order associated with the subscription.
     */
    #[JsonProperty('initialOrderReference')]
    public ?string $initialOrderReference;

    /**
     * @var ?string $action Action performed on the subscription.
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?string $result Result of the action performed, indicating success or failure.
     */
    #[JsonProperty('result')]
    public ?string $result;

    /**
     * @param array{
     *   id?: ?string,
     *   quote?: ?string,
     *   subscription?: ?string,
     *   active?: ?bool,
     *   state?: ?string,
     *   isSubscriptionEligibleForPauseByBuyer?: ?bool,
     *   isPauseScheduled?: ?bool,
     *   changed?: ?int,
     *   changedValue?: ?int,
     *   changedInSeconds?: ?int,
     *   changedDisplay?: ?string,
     *   changedDisplayIso8601?: ?DateTime,
     *   changedDisplayEmailEnhancements?: ?string,
     *   changedDisplayEmailEnhancementsWithTime?: ?string,
     *   live?: ?bool,
     *   currency?: ?string,
     *   account?: ?string,
     *   product?: ?string,
     *   sku?: ?string,
     *   display?: ?string,
     *   quantity?: ?int,
     *   adhoc?: ?bool,
     *   autoRenew?: ?bool,
     *   price?: ?float,
     *   priceDisplay?: ?string,
     *   priceInPayoutCurrency?: ?float,
     *   priceInPayoutCurrencyDisplay?: ?string,
     *   discount?: ?float,
     *   discountDisplay?: ?string,
     *   discountInPayoutCurrency?: ?float,
     *   discountInPayoutCurrencyDisplay?: ?string,
     *   subtotal?: ?float,
     *   subtotalDisplay?: ?string,
     *   subtotalInPayoutCurrency?: ?float,
     *   subtotalInPayoutCurrencyDisplay?: ?string,
     *   next?: ?int,
     *   nextValue?: ?int,
     *   nextInSeconds?: ?int,
     *   nextDisplay?: ?string,
     *   nextDisplayIso8601?: ?DateTime,
     *   end?: ?string,
     *   endValue?: ?string,
     *   endInSeconds?: ?int,
     *   endDisplay?: ?string,
     *   endDisplayIso8601?: ?DateTime,
     *   canceledDate?: ?string,
     *   canceledDateValue?: ?string,
     *   canceledDateInSeconds?: ?int,
     *   canceledDateDisplay?: ?string,
     *   canceledDateDisplayIso8601?: ?DateTime,
     *   deactivationDate?: ?string,
     *   deactivationDateValue?: ?string,
     *   deactivationDateInSeconds?: ?int,
     *   deactivationDateDisplay?: ?string,
     *   deactivationDateDisplayIso8601?: ?DateTime,
     *   sequence?: ?int,
     *   periods?: ?string,
     *   remainingPeriods?: ?string,
     *   begin?: ?int,
     *   beginValue?: ?int,
     *   beginInSeconds?: ?int,
     *   beginDisplay?: ?string,
     *   beginDisplayIso8601?: ?DateTime,
     *   beginDisplayEmailEnhancements?: ?string,
     *   beginDisplayEmailEnhancementsWithTime?: ?string,
     *   nextDisplayEmailEnhancements?: ?string,
     *   nextDisplayEmailEnhancementsWithTime?: ?string,
     *   intervalUnit?: ?string,
     *   intervalUnitAbbreviation?: ?string,
     *   intervalLength?: ?int,
     *   intervalLengthGtOne?: ?bool,
     *   nextChargeCurrency?: ?string,
     *   nextChargeDate?: ?int,
     *   nextChargeDateValue?: ?int,
     *   nextChargeDateInSeconds?: ?int,
     *   nextChargeDateDisplay?: ?string,
     *   nextChargeDateDisplayIso8601?: ?DateTime,
     *   nextChargePreTax?: ?float,
     *   nextChargePreTaxDisplay?: ?string,
     *   nextChargePreTaxInPayoutCurrency?: ?float,
     *   nextChargePreTaxInPayoutCurrencyDisplay?: ?string,
     *   nextChargeTotal?: ?float,
     *   nextChargeTotalDisplay?: ?string,
     *   nextChargeTotalInPayoutCurrency?: ?float,
     *   nextChargeTotalInPayoutCurrencyDisplay?: ?string,
     *   nextNotificationType?: ?string,
     *   nextNotificationDate?: ?int,
     *   nextNotificationDateValue?: ?int,
     *   nextNotificationDateInSeconds?: ?int,
     *   nextNotificationDateDisplay?: ?string,
     *   nextNotificationDateDisplayIso8601?: ?DateTime,
     *   paymentReminder?: ?PauseSubscriptionResponsePaymentReminder,
     *   paymentOverdue?: ?PauseSubscriptionResponsePaymentOverdue,
     *   cancellationSetting?: ?PauseSubscriptionResponseCancellationSetting,
     *   pauseDate?: ?int,
     *   pauseDateValue?: ?int,
     *   pauseDateInSeconds?: ?int,
     *   pauseDateDisplay?: ?string,
     *   pauseDateDisplayIso8601?: ?DateTime,
     *   resumeDate?: ?int,
     *   resumeDateValue?: ?int,
     *   resumeDateInSeconds?: ?int,
     *   resumeDateDisplay?: ?string,
     *   resumeDateDisplayIso8601?: ?DateTime,
     *   fulfillments?: ?array<string, mixed>,
     *   instructions?: ?array<PauseSubscriptionResponseInstructionsItem>,
     *   initialOrderId?: ?string,
     *   initialOrderReference?: ?string,
     *   action?: ?string,
     *   result?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->quote = $values['quote'] ?? null;
        $this->subscription = $values['subscription'] ?? null;
        $this->active = $values['active'] ?? null;
        $this->state = $values['state'] ?? null;
        $this->isSubscriptionEligibleForPauseByBuyer = $values['isSubscriptionEligibleForPauseByBuyer'] ?? null;
        $this->isPauseScheduled = $values['isPauseScheduled'] ?? null;
        $this->changed = $values['changed'] ?? null;
        $this->changedValue = $values['changedValue'] ?? null;
        $this->changedInSeconds = $values['changedInSeconds'] ?? null;
        $this->changedDisplay = $values['changedDisplay'] ?? null;
        $this->changedDisplayIso8601 = $values['changedDisplayIso8601'] ?? null;
        $this->changedDisplayEmailEnhancements = $values['changedDisplayEmailEnhancements'] ?? null;
        $this->changedDisplayEmailEnhancementsWithTime = $values['changedDisplayEmailEnhancementsWithTime'] ?? null;
        $this->live = $values['live'] ?? null;
        $this->currency = $values['currency'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->product = $values['product'] ?? null;
        $this->sku = $values['sku'] ?? null;
        $this->display = $values['display'] ?? null;
        $this->quantity = $values['quantity'] ?? null;
        $this->adhoc = $values['adhoc'] ?? null;
        $this->autoRenew = $values['autoRenew'] ?? null;
        $this->price = $values['price'] ?? null;
        $this->priceDisplay = $values['priceDisplay'] ?? null;
        $this->priceInPayoutCurrency = $values['priceInPayoutCurrency'] ?? null;
        $this->priceInPayoutCurrencyDisplay = $values['priceInPayoutCurrencyDisplay'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->discountDisplay = $values['discountDisplay'] ?? null;
        $this->discountInPayoutCurrency = $values['discountInPayoutCurrency'] ?? null;
        $this->discountInPayoutCurrencyDisplay = $values['discountInPayoutCurrencyDisplay'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->subtotalDisplay = $values['subtotalDisplay'] ?? null;
        $this->subtotalInPayoutCurrency = $values['subtotalInPayoutCurrency'] ?? null;
        $this->subtotalInPayoutCurrencyDisplay = $values['subtotalInPayoutCurrencyDisplay'] ?? null;
        $this->next = $values['next'] ?? null;
        $this->nextValue = $values['nextValue'] ?? null;
        $this->nextInSeconds = $values['nextInSeconds'] ?? null;
        $this->nextDisplay = $values['nextDisplay'] ?? null;
        $this->nextDisplayIso8601 = $values['nextDisplayIso8601'] ?? null;
        $this->end = $values['end'] ?? null;
        $this->endValue = $values['endValue'] ?? null;
        $this->endInSeconds = $values['endInSeconds'] ?? null;
        $this->endDisplay = $values['endDisplay'] ?? null;
        $this->endDisplayIso8601 = $values['endDisplayIso8601'] ?? null;
        $this->canceledDate = $values['canceledDate'] ?? null;
        $this->canceledDateValue = $values['canceledDateValue'] ?? null;
        $this->canceledDateInSeconds = $values['canceledDateInSeconds'] ?? null;
        $this->canceledDateDisplay = $values['canceledDateDisplay'] ?? null;
        $this->canceledDateDisplayIso8601 = $values['canceledDateDisplayIso8601'] ?? null;
        $this->deactivationDate = $values['deactivationDate'] ?? null;
        $this->deactivationDateValue = $values['deactivationDateValue'] ?? null;
        $this->deactivationDateInSeconds = $values['deactivationDateInSeconds'] ?? null;
        $this->deactivationDateDisplay = $values['deactivationDateDisplay'] ?? null;
        $this->deactivationDateDisplayIso8601 = $values['deactivationDateDisplayIso8601'] ?? null;
        $this->sequence = $values['sequence'] ?? null;
        $this->periods = $values['periods'] ?? null;
        $this->remainingPeriods = $values['remainingPeriods'] ?? null;
        $this->begin = $values['begin'] ?? null;
        $this->beginValue = $values['beginValue'] ?? null;
        $this->beginInSeconds = $values['beginInSeconds'] ?? null;
        $this->beginDisplay = $values['beginDisplay'] ?? null;
        $this->beginDisplayIso8601 = $values['beginDisplayIso8601'] ?? null;
        $this->beginDisplayEmailEnhancements = $values['beginDisplayEmailEnhancements'] ?? null;
        $this->beginDisplayEmailEnhancementsWithTime = $values['beginDisplayEmailEnhancementsWithTime'] ?? null;
        $this->nextDisplayEmailEnhancements = $values['nextDisplayEmailEnhancements'] ?? null;
        $this->nextDisplayEmailEnhancementsWithTime = $values['nextDisplayEmailEnhancementsWithTime'] ?? null;
        $this->intervalUnit = $values['intervalUnit'] ?? null;
        $this->intervalUnitAbbreviation = $values['intervalUnitAbbreviation'] ?? null;
        $this->intervalLength = $values['intervalLength'] ?? null;
        $this->intervalLengthGtOne = $values['intervalLengthGtOne'] ?? null;
        $this->nextChargeCurrency = $values['nextChargeCurrency'] ?? null;
        $this->nextChargeDate = $values['nextChargeDate'] ?? null;
        $this->nextChargeDateValue = $values['nextChargeDateValue'] ?? null;
        $this->nextChargeDateInSeconds = $values['nextChargeDateInSeconds'] ?? null;
        $this->nextChargeDateDisplay = $values['nextChargeDateDisplay'] ?? null;
        $this->nextChargeDateDisplayIso8601 = $values['nextChargeDateDisplayIso8601'] ?? null;
        $this->nextChargePreTax = $values['nextChargePreTax'] ?? null;
        $this->nextChargePreTaxDisplay = $values['nextChargePreTaxDisplay'] ?? null;
        $this->nextChargePreTaxInPayoutCurrency = $values['nextChargePreTaxInPayoutCurrency'] ?? null;
        $this->nextChargePreTaxInPayoutCurrencyDisplay = $values['nextChargePreTaxInPayoutCurrencyDisplay'] ?? null;
        $this->nextChargeTotal = $values['nextChargeTotal'] ?? null;
        $this->nextChargeTotalDisplay = $values['nextChargeTotalDisplay'] ?? null;
        $this->nextChargeTotalInPayoutCurrency = $values['nextChargeTotalInPayoutCurrency'] ?? null;
        $this->nextChargeTotalInPayoutCurrencyDisplay = $values['nextChargeTotalInPayoutCurrencyDisplay'] ?? null;
        $this->nextNotificationType = $values['nextNotificationType'] ?? null;
        $this->nextNotificationDate = $values['nextNotificationDate'] ?? null;
        $this->nextNotificationDateValue = $values['nextNotificationDateValue'] ?? null;
        $this->nextNotificationDateInSeconds = $values['nextNotificationDateInSeconds'] ?? null;
        $this->nextNotificationDateDisplay = $values['nextNotificationDateDisplay'] ?? null;
        $this->nextNotificationDateDisplayIso8601 = $values['nextNotificationDateDisplayIso8601'] ?? null;
        $this->paymentReminder = $values['paymentReminder'] ?? null;
        $this->paymentOverdue = $values['paymentOverdue'] ?? null;
        $this->cancellationSetting = $values['cancellationSetting'] ?? null;
        $this->pauseDate = $values['pauseDate'] ?? null;
        $this->pauseDateValue = $values['pauseDateValue'] ?? null;
        $this->pauseDateInSeconds = $values['pauseDateInSeconds'] ?? null;
        $this->pauseDateDisplay = $values['pauseDateDisplay'] ?? null;
        $this->pauseDateDisplayIso8601 = $values['pauseDateDisplayIso8601'] ?? null;
        $this->resumeDate = $values['resumeDate'] ?? null;
        $this->resumeDateValue = $values['resumeDateValue'] ?? null;
        $this->resumeDateInSeconds = $values['resumeDateInSeconds'] ?? null;
        $this->resumeDateDisplay = $values['resumeDateDisplay'] ?? null;
        $this->resumeDateDisplayIso8601 = $values['resumeDateDisplayIso8601'] ?? null;
        $this->fulfillments = $values['fulfillments'] ?? null;
        $this->instructions = $values['instructions'] ?? null;
        $this->initialOrderId = $values['initialOrderId'] ?? null;
        $this->initialOrderReference = $values['initialOrderReference'] ?? null;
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
