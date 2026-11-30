<?php

namespace DFS\Quotes\Types;

enum CreateQuoteRequestFulfillmentTerm: string
{
    case OnPayment = "ON_PAYMENT";
    case OnQuoteAcceptance = "ON_QUOTE_ACCEPTANCE";
}
