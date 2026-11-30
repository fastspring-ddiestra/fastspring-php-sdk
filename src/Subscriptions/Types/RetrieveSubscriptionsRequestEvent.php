<?php

namespace DFS\Subscriptions\Types;

enum RetrieveSubscriptionsRequestEvent: string
{
    case Canceled = "canceled";
    case Charged = "charged";
    case Created = "created";
    case Deactivated = "deactivated";
    case Trialended = "trialended";
    case Trialstarted = "trialstarted";
}
