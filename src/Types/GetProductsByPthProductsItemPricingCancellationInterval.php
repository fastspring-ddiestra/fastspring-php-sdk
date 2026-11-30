<?php

namespace DFS\Types;

enum GetProductsByPthProductsItemPricingCancellationInterval: string
{
    case Day = "day";
    case Week = "week";
    case Month = "month";
}
