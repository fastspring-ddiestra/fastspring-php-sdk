<?php

namespace DFS\Types;

enum DeleteCodesSuccessResponseResult: string
{
    case Success = "success";
    case Error = "error";
}
