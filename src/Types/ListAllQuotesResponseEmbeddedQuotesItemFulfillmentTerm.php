<?php

namespace DFS\Types;

enum ListAllQuotesResponseEmbeddedQuotesItemFulfillmentTerm: string
{
    case OnPayment = "ON_PAYMENT";
    case OnQuoteAcceptance = "ON_QUOTE_ACCEPTANCE";
}
