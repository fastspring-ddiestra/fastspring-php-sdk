<?php

namespace DFS\Subscriptions\Types;

enum RetrieveSubscriptionsRequestScope: string
{
    case All = "all";
    case Live = "live";
    case Test = "test";
}
