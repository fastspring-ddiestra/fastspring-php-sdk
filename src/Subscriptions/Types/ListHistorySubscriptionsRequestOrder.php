<?php

namespace DFS\Subscriptions\Types;

enum ListHistorySubscriptionsRequestOrder: string
{
    case Increasing = "increasing";
    case Decreasing = "decreasing";
}
