<?php

namespace DFS\Types;

enum InvoiceStatus: string
{
    case Canceled = "CANCELED";
    case Open = "OPEN";
    case PaymentAccepted = "PAYMENT_ACCEPTED";
    case Complete = "COMPLETE";
    case Paid = "PAID";
    case Pending = "PENDING";
    case Void = "VOID";
}
