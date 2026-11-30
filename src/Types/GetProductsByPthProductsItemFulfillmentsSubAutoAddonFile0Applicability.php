<?php

namespace DFS\Types;

enum GetProductsByPthProductsItemFulfillmentsSubAutoAddonFile0Applicability: string
{
    case Always = "ALWAYS";
    case Base = "BASE";
    case Configuration = "CONFIGURATION";
    case RebillOnly = "REBILL_ONLY";
    case NonRebillOnly = "NON_REBILL_ONLY";
}
