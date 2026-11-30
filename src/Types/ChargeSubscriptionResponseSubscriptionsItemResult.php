<?php

namespace DFS\Types;

enum ChargeSubscriptionResponseSubscriptionsItemResult: string
{
    case Success = "success";
    case Error = "error";
}
