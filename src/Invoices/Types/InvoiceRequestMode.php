<?php

namespace DFS\Invoices\Types;

enum InvoiceRequestMode: string
{
    case Test = "TEST";
    case Live = "LIVE";
}
