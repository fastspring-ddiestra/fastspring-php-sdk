<?php

namespace DFS\Subscriptions\Types;

enum ListHistorySubscriptionsRequestScope: string
{
    case BasePlan = "base_plan";
    case AddOn = "add_on";
}
