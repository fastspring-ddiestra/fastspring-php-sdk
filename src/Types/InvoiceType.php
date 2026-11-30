<?php

namespace DFS\Types;

enum InvoiceType: string
{
    case CreditMemo = "CREDIT_MEMO";
    case Invoice = "INVOICE";
    case FullTaxRefund = "FULL_TAX_REFUND";
    case PartialRefund = "PARTIAL_REFUND";
    case FullRefund = "FULL_REFUND";
    case PaymentInvoice = "PAYMENT_INVOICE";
}
