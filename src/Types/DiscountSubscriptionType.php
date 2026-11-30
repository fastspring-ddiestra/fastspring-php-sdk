<?php

namespace DFS\Types;

enum DiscountSubscriptionType: string
{
    case Amount = "amount";
    case Percent = "percent";
}
