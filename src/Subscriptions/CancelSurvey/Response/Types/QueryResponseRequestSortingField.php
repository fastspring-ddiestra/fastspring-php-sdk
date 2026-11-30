<?php

namespace DFS\Subscriptions\CancelSurvey\Response\Types;

enum QueryResponseRequestSortingField: string
{
    case CreationTime = "creationTime";
    case ReasonId = "reasonId";
}
