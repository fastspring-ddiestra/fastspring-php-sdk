<?php

namespace DFS\Subscriptions\Types;

enum RetrieveSubscriptionsRequestStatus: string
{
    case Active = "active";
    case Canceled = "canceled";
    case Deactivated = "deactivated";
    case Overdue = "overdue";
    case Trial = "trial";
}
