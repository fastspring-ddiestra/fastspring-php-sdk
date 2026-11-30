<?php

namespace DFS\Products\Types;

enum CreateoneormorenewproductsRequestProductsItemPricingCancellationInterval: string
{
    case Day = "day";
    case Week = "week";
    case Month = "month";
}
