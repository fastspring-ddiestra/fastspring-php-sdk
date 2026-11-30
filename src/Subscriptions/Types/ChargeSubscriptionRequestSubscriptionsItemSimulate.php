<?php

namespace DFS\Subscriptions\Types;

enum ChargeSubscriptionRequestSubscriptionsItemSimulate: string
{
    case Failure = "failure";
    case Success = "success";
}
