<?php

namespace DFS\Types;

enum QuoteStatus: string
{
    case Open = "OPEN";
    case Canceled = "CANCELED";
    case AwaitingPayment = "AWAITING_PAYMENT";
    case Completed = "COMPLETED";
    case Expired = "EXPIRED";
}
