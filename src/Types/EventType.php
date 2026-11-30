<?php

namespace DFS\Types;

enum EventType: string
{
    case AccountCreated = "account.created";
    case AccountUpdated = "account.updated";
    case FulfillmentCreated = "fulfillment.created";
    case MailingListEntryUpdated = "mailingListEntry.updated";
    case OrderApprovalPending = "order.approval.pending";
    case OrderCanceled = "order.canceled";
    case OrderChargeCompleted = "order.charge.completed";
    case OrderCompleted = "order.completed";
    case OrderFailed = "order.failed";
    case OrderPaymentPending = "order.payment.pending";
    case OrderReferenceCreated = "order.reference.created";
    case PayoutEntryCreated = "payoutEntry.created";
    case ReturnCreated = "return.created";
    case SubscriptionActivated = "subscription.activated";
    case SubscriptionCanceled = "subscription.canceled";
    case SubscriptionChargeCompleted = "subscription.charge.completed";
    case SubscriptionChargeFailed = "subscription.charge.failed";
    case SubscriptionDeactivated = "subscription.deactivated";
    case SubscriptionPaymentOverdue = "subscription.payment.overdue";
    case SubscriptionPaymentReminder = "subscription.payment.reminder";
    case SubscriptionTrialReminder = "subscription.trial.reminder";
    case SubscriptionUpdated = "subscription.updated";
    case SubscriptionUncanceled = "subscription.uncanceled";
    case SubscriptionPaused = "subscription.paused";
    case SubscriptionResumed = "subscription.resumed";
    case TaxIdValidationCompleted = "taxId.validation.completed";
    case InvoiceCreated = "invoice.created";
    case InvoiceStatusChanged = "invoice.statusChanged";
    case QuoteCreated = "quote.created";
    case QuoteCompleted = "quote.completed";
    case QuoteCanceled = "quote.canceled";
    case QuoteExpired = "quote.expired";
    case QuoteStatusChanged = "quote.statusChanged";
    case QuoteUpdated = "quote.updated";
}
