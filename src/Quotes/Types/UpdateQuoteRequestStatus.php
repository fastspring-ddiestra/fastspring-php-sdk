<?php

namespace DFS\Quotes\Types;

enum UpdateQuoteRequestStatus: string
{
    case Open = "OPEN";
    case Canceled = "CANCELED";
    case AwaitingPayment = "AWAITING_PAYMENT";
    case Completed = "COMPLETED";
    case Expired = "EXPIRED";
}
