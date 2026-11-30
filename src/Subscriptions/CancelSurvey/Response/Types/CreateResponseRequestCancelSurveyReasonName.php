<?php

namespace DFS\Subscriptions\CancelSurvey\Response\Types;

enum CreateResponseRequestCancelSurveyReasonName: string
{
    case Cost = "cost";
    case Need = "need";
    case Usability = "usability";
    case Support = "support";
    case Integration = "integration";
    case Alternative = "alternative";
    case Other = "other";
}
