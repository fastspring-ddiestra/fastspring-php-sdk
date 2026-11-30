<?php

namespace DFS\Types;

enum QuoteFulfillmentTerm: string
{
    case OnPayment = "ON_PAYMENT";
    case OnQuoteAcceptance = "ON_QUOTE_ACCEPTANCE";
}
