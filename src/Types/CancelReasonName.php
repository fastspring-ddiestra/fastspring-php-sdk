<?php

namespace DFS\Types;

enum CancelReasonName: string
{
    case Cost = "cost";
    case Need = "need";
    case Usability = "usability";
    case Support = "support";
    case Integration = "integration";
    case Alternative = "alternative";
    case Other = "other";
}
