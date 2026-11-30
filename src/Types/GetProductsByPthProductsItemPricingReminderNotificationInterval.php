<?php

namespace DFS\Types;

enum GetProductsByPthProductsItemPricingReminderNotificationInterval: string
{
    case Day = "day";
    case Week = "week";
    case Month = "month";
    case Year = "year";
}
