<?php

namespace DFS\Orders\Types;

enum ListOrdersRequestScope: string
{
    case All = "all";
    case Live = "live";
    case Test = "test";
}
