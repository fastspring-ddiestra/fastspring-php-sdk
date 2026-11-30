<?php

namespace DFS\Types;

enum GetProductsByPthProductsItemPricingOverdueNotificationInterval: string
{
    case Day = "day";
    case Week = "week";
    case Month = "month";
    case Year = "year";
}
