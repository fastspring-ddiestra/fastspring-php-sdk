<?php

namespace DFS\Types;

enum DiscountConfigType: string
{
    case Percent = "percent";
    case Flat = "flat";
}
