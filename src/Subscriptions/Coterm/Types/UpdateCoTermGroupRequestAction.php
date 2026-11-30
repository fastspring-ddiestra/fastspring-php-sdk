<?php

namespace DFS\Subscriptions\Coterm\Types;

enum UpdateCoTermGroupRequestAction: string
{
    case Add = "ADD";
    case Remove = "REMOVE";
}
