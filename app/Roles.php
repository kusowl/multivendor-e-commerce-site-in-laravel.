<?php

namespace App;

enum Roles: string
{
    case Customer = 'customer';
    case Vendor = 'vendor';
    case DeliveryPartner = 'partner';
    case Admin = 'admin';
}
