<?php

namespace DFS\Products\Types;

enum CreateoneormorenewproductsRequestProductsItemPricingReminderNotificationInterval: string
{
    case Day = "day";
    case Week = "week";
    case Month = "month";
    case Year = "year";
}
