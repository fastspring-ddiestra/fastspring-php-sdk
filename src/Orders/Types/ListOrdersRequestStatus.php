<?php

namespace DFS\Orders\Types;

enum ListOrdersRequestStatus: string
{
    case Completed = "completed";
    case Canceled = "canceled";
    case Failed = "failed";
}
