<?php

namespace DFS\Returns\Types;

enum PostReturnsRequestReturnsItemRefundType: string
{
    case Full = "FULL";
    case Partial = "PARTIAL";
}
