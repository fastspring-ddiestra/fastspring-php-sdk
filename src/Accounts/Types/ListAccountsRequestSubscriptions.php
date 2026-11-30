<?php

namespace DFS\Accounts\Types;

enum ListAccountsRequestSubscriptions: string
{
    case Active = "active";
    case Ended = "ended";
    case Canceled = "canceled";
    case Started = "started";
}
