<?php

namespace DFS\Products\Types;

enum CreateoneormorenewproductsRequestProductsItemPricingQuantityBehavior: string
{
    case Allow = "allow";
    case Lock = "lock";
    case Hide = "hide";
}
