<?php

namespace DFS\Types;

enum GetProductsByPthProductsItemPricingQuantityBehavior: string
{
    case Allow = "allow";
    case Lock = "lock";
    case Hide = "hide";
}
