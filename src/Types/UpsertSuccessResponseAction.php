<?php

namespace DFS\Types;

enum UpsertSuccessResponseAction: string
{
    case CouponCreate = "coupon.create";
    case CouponUpdate = "coupon.update";
}
