<?php

namespace DFS\Subscriptions\Types;

enum ListSubscriptionsRequestScope: string
{
    case All = "all";
    case Live = "live";
    case Test = "test";
}
