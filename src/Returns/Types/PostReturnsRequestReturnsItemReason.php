<?php

namespace DFS\Returns\Types;

enum PostReturnsRequestReturnsItemReason: string
{
    case CompatibilityIssue = "COMPATIBILITY_ISSUE";
    case Discount = "DISCOUNT";
    case DuplicateOrder = "DUPLICATE_ORDER";
    case Fraud = "FRAUD";
    case OrderError = "ORDER_ERROR";
    case ProductDifference = "PRODUCT_DIFFERENCE";
    case ProductNotReceived = "PRODUCT_NOT_RECEIVED";
    case TaxRefund = "TAX_REFUND";
    case Other = "OTHER";
    case None = "NONE";
}
