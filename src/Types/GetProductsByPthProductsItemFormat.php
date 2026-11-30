<?php

namespace DFS\Types;

enum GetProductsByPthProductsItemFormat: string
{
    case Digital = "digital";
    case Physical = "physical";
    case DigitalAndPhysical = "digital-and-physical";
}
