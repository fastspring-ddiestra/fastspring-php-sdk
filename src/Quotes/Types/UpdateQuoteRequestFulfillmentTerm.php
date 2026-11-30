<?php

namespace DFS\Quotes\Types;

enum UpdateQuoteRequestFulfillmentTerm: string
{
    case OnPayment = "ON_PAYMENT";
    case OnQuoteAcceptance = "ON_QUOTE_ACCEPTANCE";
}
