<?php

namespace DFS\Types;

enum GetProductsByPthProductsItemPricingInterval: string
{
    case Week = "week";
    case Month = "month";
    case Year = "year";
}
