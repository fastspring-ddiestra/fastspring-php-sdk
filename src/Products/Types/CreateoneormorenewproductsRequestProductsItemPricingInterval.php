<?php

namespace DFS\Products\Types;

enum CreateoneormorenewproductsRequestProductsItemPricingInterval: string
{
    case Week = "week";
    case Month = "month";
    case Year = "year";
}
