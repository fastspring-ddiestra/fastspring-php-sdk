<?php

namespace DFS\Products\Types;

enum CreateoneormorenewproductsRequestProductsItemFormat: string
{
    case Digital = "digital";
    case Physical = "physical";
    case DigitalAndPhysical = "digital-and-physical";
}
