<?php

namespace DFS\Types;

enum GetProductsByPthProductsItemOffersItemType: string
{
    case Upsell = "upsell";
    case Downsell = "downsell";
    case CrossSell = "cross-sell";
    case Upgrade = "upgrade";
    case Crossgrade = "crossgrade";
    case Downgrade = "downgrade";
    case Addon = "addon";
    case Alternatives = "alternatives";
}
