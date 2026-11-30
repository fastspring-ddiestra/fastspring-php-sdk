<?php

namespace DFS\Types;

enum MultiDiscountTierType: string
{
    case Percent = "percent";
    case Flat = "flat";
}
