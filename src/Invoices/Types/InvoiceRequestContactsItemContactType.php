<?php

namespace DFS\Invoices\Types;

enum InvoiceRequestContactsItemContactType: string
{
    case DeliverTo = "deliverTo";
    case BillTo = "billTo";
}
