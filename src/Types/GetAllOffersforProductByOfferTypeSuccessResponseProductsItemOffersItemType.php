<?php

namespace DFS\Types;

enum GetAllOffersforProductByOfferTypeSuccessResponseProductsItemOffersItemType: string
{
    case Addon = "addon";
    case Alternatives = "alternatives";
    case CrossSell = "cross-sell";
    case Crossgrade = "crossgrade";
    case Downgrade = "downgrade";
    case Downsell = "downsell";
    case Upsell = "upsell";
    case Upgrade = "upgrade";
}
