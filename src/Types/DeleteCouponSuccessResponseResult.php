<?php

namespace DFS\Types;

enum DeleteCouponSuccessResponseResult: string
{
    case Success = "success";
    case Error = "error";
}
